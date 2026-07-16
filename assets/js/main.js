$(function () {

    // mobile nav
    $('.nav-toggle').on('click', function () {
        $('.nav').toggleClass('open');
    });

    // scroll reveal — stagger elements marked .reveal
    var $reveals = $('.reveal');
    function showInView() {
        var trigger = $(window).scrollTop() + $(window).height() - 60;
        $reveals.each(function (i) {
            if ($(this).offset().top < trigger) {
                var el = this;
                setTimeout(function () { $(el).addClass('in'); }, (i % 4) * 70);
            }
        });
    }
    showInView();
    $(window).on('scroll resize', showInView);

    // live filter for the books table (Search part of CRUD)
    $('#bookSearch').on('keyup', function () {
        var q = $(this).val().toLowerCase();
        var hits = 0;
        $('#bookTable tbody tr').each(function () {
            var match = $(this).text().toLowerCase().indexOf(q) > -1;
            $(this).toggle(match);
            if (match) hits++;
        });
        $('#noHits').toggle(hits === 0);
    });

    // live filter for book cards (Books gallery)
    $('#cardSearch').on('keyup', function () {
        var q = $(this).val().toLowerCase();
        $('.book[data-search]').each(function () {
            $(this).toggle($(this).attr('data-search').indexOf(q) > -1);
        });
    });

    // confirm before delete
    $('.js-del').on('click', function (e) {
        if (!confirm('Delete this book from the catalogue?')) e.preventDefault();
    });

    // slide the add/edit form open
    $('#toggleForm').on('click', function () {
        $('#bookForm').slideToggle(200);
    });
});
