$(function() {
    $('body').on('click', '#top10players .loadplayer', function (e) {
        e.preventDefault();
        $('.loadplayer').removeClass("active");
        $(this).addClass("active");
        loadPlayer();
    });
    $('#dwzelo').on('click', function (e) {
        $('#elo,#dwz').removeClass("active");
        var ac=$('#dwzelo').prop("checked")?"elo":"dwz";
        $("#"+ac).addClass("active");

        loadPlayer();
    });

    function loadPlayer(){
        $('#t10content').addClass('loading');
        $('#t10content .inner').load(window.location.toString() + "?a=9",{
            "area":$('.loadplayer.active').attr("data-area"),
            "rating":$('#dwzelo').prop("checked")?"elo":"dwz",
            "module_id":$('#top10players input[name="module_id"]').val()

        },function(e){
            $('#t10content').removeClass('loading');
        });
    }
});

