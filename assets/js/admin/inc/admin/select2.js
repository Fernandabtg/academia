$(document).ready(function(){


    // selects pattern
    /**
     * Select2 Portuguese (Portugal) translation
     */
    (function ($) {
        "use strict";

        $.fn.select2.locales['pt-PT'] = {
            formatNoMatches: function () { return "Nenhum resultado encontrado"; },
            formatInputTooShort: function (input, min) { var n = min - input.length; return "Introduza " + n + " car" + (n == 1 ? "ácter" : "acteres"); },
            formatInputTooLong: function (input, max) { var n = input.length - max; return "Apague " + n + " car" + (n == 1 ? "ácter" : "acteres"); },
            formatSelectionTooBig: function (limit) { return "Só é possível selecionar " + limit + " elemento" + (limit == 1 ? "" : "s"); },
            formatLoadMore: function (pageNumber) { return "Carregando resultados…"; },
            formatSearching: function () { return "Pesquisando…"; }
        };

        $.extend($.fn.select2.defaults, $.fn.select2.locales['pt-PT']);
    
    })(jQuery);

    $('.select2').each(function() {

        var input = this;

        var url = $(this).attr('data-url');
        var icon = $(this).attr('data-icon');

        $(input).select2({
            multiple: true,
            formatSelection: function (tag) {
                return '<i class="'+icon+'"></i> '+tag.text;
            },
            formatResult: function (tag) {
                return '<i class="'+icon+'"></i> '+tag.text;
            },
            ajax:{
                quietMillis:500,
                type:'POST',
                url: baseUrl+url,
                dataType:'json',

                data:function (params) {
                  return {
                    q: params,
                    page: params.page
                  };
                },
                results: function (data) {
                  var myResults = [];
                    $.each(data, function (index, item) {
                        myResults.push({
                            'id': item.text,
                            'text': item.text
                        });
                    });
                    return {
                        results: myResults
                    };
                }
            },
            createSearchChoice:function(term, data) {
                if ( $(data).filter( function() {
                    return this.text.localeCompare(term)===0;
                }).length===0) {
                	term = term.replace(/,|\|/g, '-').trim();
                    return {id:term, text:term};
                }
            },
            initSelection: function (element,callback){
                var data = [];
                $(element.val().split(",")).each(function () {
                    data.push({id: this, text: this});
                });
                callback(data);

                // var data = JSON.parse($(element).val());

                // callback(data);
            }
        });
    });
});
