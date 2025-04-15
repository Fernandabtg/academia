$(document).ready(function(){
  if ($('.tinymce').length) {

    tinymce.init({
      selector: '.tinymce',
      height: 500,
      theme: 'modern',
      language: 'pt_BR',
      plugins: [
        'advlist autolink lists link  image charmap print preview hr anchor pagebreak',
        'searchreplace wordcount visualblocks visualchars code fullscreen',
        'insertdatetime media nonbreaking save table contextmenu directionality',
        'template paste textcolor colorpicker textpattern imagetools codesample toc jbimages'
      ],
      toolbar1: 'undo redo | insert | styleselect | fontsizeselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | unlink link image jbimages',
      toolbar2: 'print preview media | forecolor backcolor | codesample | fontsizeselect',
      content_css: [
        '../../../assets/js/admin/tinymce/content.css'
      ],
      browser_spellcheck : true,
      relative_urls: false,
      fontsize_formats: '8px 10px 12px 14px 15px 18px 24px 36px',
      extended_valid_elements : 'iframe[src|frameborder|style|scrolling|class|width|height|name|align]'
    });
  }
});
