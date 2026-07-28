<?php

declare(strict_types=1);

/*
 * Contao DSB Bundle
 *
 * Urspruenglich entwickelt von der redmind GmbH fuer den Deutschen Schachbund e.V.
 *
 * @copyright  Copyright (c) 2020, redmind GmbH
 * @author     redmind GmbH <info@redmind.de>
 * @license    proprietary
 */

namespace Schachbulle\DsbBundle\FrontendModule;

use Contao\CoreBundle\Exception\ResponseException;
use Contao\FrontendTemplate;
use Contao\StringUtil;
use Schachbulle\DsbBundle\Helper\Helper;
use Symfony\Component\HttpFoundation\Response;

/**
 * Gemeinsame Logik der Top-Spieler-Module (Rangliste aus einem JSON-Feed).
 */
abstract class AbstractTopPlayerModule extends AbstractDsbModule
{
    /**
     * Erlaubte Bereiche (Werte des data-area-Attributs).
     *
     * @var array<int,string>
     */
    protected $areas = [];

    /**
     * Vorausgewaehlter Bereich.
     *
     * @var string
     */
    protected $defaultArea = '';

    /**
     * Template des nachladbaren Inhaltsbereichs.
     *
     * @var string
     */
    protected $innerTemplateName = '';

    /**
     * Modultyp fuer die Backend-Platzhalter-Ausgabe.
     *
     * @var string
     */
    protected $moduleType = '';

    /**
     * Platzhalterbild, falls zu einem Spieler kein Foto hinterlegt ist.
     *
     * @var string
     */
    protected $placeholderImage = 'files/dsb_rm/layout/images/top10_placeholder.png';

    /**
     * @var FrontendTemplate|null
     */
    protected $innerTemplate;

    /**
     * Liefert den Schluessel des Bereichs im JSON-Feed.
     *
     * @param string $feedType "dwz" oder "elo"
     * @param string $area     Gewaehlter Bereich
     */
    abstract protected function getFeedKey(string $feedType, string $area): string;

    /**
     * {@inheritdoc}
     */
    public function generate()
    {
        if ($this->isBackendRequest()) {
            return $this->generateBackendWildcard($this->moduleType);
        }

        $request = $this->getRequest();

        $feedType = 'dwz';
        $area = $this->defaultArea;

        if (null !== $request) {
            $feedType = (string) ($request->request->get('rating') ?: 'dwz');
            $area = (string) ($request->request->get('area') ?: $this->defaultArea);
        }

        $this->innerTemplate = new FrontendTemplate($this->innerTemplateName);
        $this->innerTemplate->imgSize = $this->imgSize;

        $this->parseFeed($feedType, $area);

        if (null !== $request && $request->isXmlHttpRequest()) {
            // Nur das angefragte Modul antwortet
            if ((string) $request->request->get('module_id') !== (string) $this->id) {
                return '';
            }

            if (\in_array($request->request->get('area'), $this->areas, true)) {
                throw new ResponseException(new Response($this->innerTemplate->parse()));
            }
        }

        return parent::generate();
    }

    /**
     * {@inheritdoc}
     */
    protected function compile(): void
    {
        $this->Template->inner = $this->innerTemplate->parse();
    }

    /**
     * Liest die Rangliste aus dem JSON-Feed und reichert sie mit Verbands-Links an.
     */
    protected function parseFeed(string $feedType, string $area): void
    {
        $feedType = 'elo' === $feedType ? 'elo' : 'dwz';
        $feed = 'elo' === $feedType ? $this->eloFeed : $this->dwzFeed;

        $players = [];

        if (\is_string($feed) && '' !== $feed && is_file($feed)) {
            $ratings = json_decode((string) file_get_contents($feed), true);
            $key = $this->getFeedKey($feedType, $area);

            if (\is_array($ratings) && \is_array($ratings[$key] ?? null)) {
                $players = $this->addPictures($this->addAssociationLinks($ratings[$key]));
            }
        }

        $this->innerTemplate->area = strtoupper($feedType);
        $this->innerTemplate->players = $players;
    }

    /**
     * Erzeugt zu jedem Spieler die Bilddaten fuer das Template.
     *
     * Ersetzt das fruehere \Picture::create() im Template und faellt auf das
     * Platzhalterbild zurueck, wenn kein Foto existiert.
     *
     * @param array<int|string,mixed> $players
     *
     * @return array<int|string,mixed>
     */
    private function addPictures(array $players): array
    {
        $size = StringUtil::deserialize($this->imgSize);

        foreach ($players as $index => $player) {
            if (!\is_array($player)) {
                continue;
            }

            $foto = (string) ($player['foto'] ?? '');

            $players[$index]['picture'] = Helper::getPictureData($foto, $size)
                ?? Helper::getPictureData($this->placeholderImage, $size);
        }

        return $players;
    }

    /**
     * Verlinkt die Landesverbands-Kuerzel gemaess Modul-Konfiguration.
     *
     * @param array<int|string,mixed> $players
     *
     * @return array<int|string,mixed>
     */
    private function addAssociationLinks(array $players): array
    {
        $links = [];

        foreach (StringUtil::deserialize($this->verbandLinks, true) as $t) {
            if (\is_array($t) && !empty($t['abbr']) && !empty($t['linkid'])) {
                $links[$t['abbr']] = $t['linkid'];
            }
        }

        if (!$links) {
            return $players;
        }

        foreach ($players as $index => $player) {
            $verband = \is_array($player) ? ($player['verband'] ?? '') : '';

            if ('' !== $verband && isset($links[$verband])) {
                $players[$index]['verband'] = '<a href="'.$links[$verband].'">'.$verband.'</a>';
            }
        }

        return $players;
    }
}
