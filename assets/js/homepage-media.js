/* Retain optional homepage media controls; menu anchors use native navigation. */
jQuery(function ($) {
  $('.spark-homepage .video-mac-view, .spark-homepage .video-mac-view-fr').on('click', function () {
    var url = $(this).attr('loc');
    if (url) {
      window.open(url, '_blank', 'noopener');
    }
  });

  $('.spark-homepage .video-transcript-pop, .spark-homepage .video-transcript-pop-fr').on('click', function () {
    var transcript = document.getElementById('pop-transcript-' + $(this).attr('rel-id'));
    if (!transcript) {
      return;
    }
    var popup = window.open('', '_blank');
    if (popup) {
      popup.opener = null;
      popup.document.open();
      popup.document.write(transcript.innerHTML);
      popup.document.close();
    }
  });
});
