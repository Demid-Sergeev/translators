/******/ (() => { // webpackBootstrap
/*!**********************************!*\
  !*** ./backend/views/js/test.js ***!
  \**********************************/
$(document).ready(function () {
  $('.btn-test').on('click', function () {
    var url = $(this).data('url');
    $.ajax({
      type: 'GET',
      url: url,
      success: function success(result) {
        $('#result').text(result);
      }
    });
  });
});
/******/ })()
;