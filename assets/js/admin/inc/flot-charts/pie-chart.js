$(document).ready(function () {
    /*---------------------------------
        Pie Chart
    ---------------------------------*/
    if ($("#pie-chart")[0]) {
        $.plot("#pie-chart", pieData, objconfiguracao);
    }

    if ($("#pie-chart2")[0]) {
        $.plot("#pie-chart2", pieData2, objconfiguracao2);
    }

    if ($("#pie-chart4")[0]) {
        $.plot("#pie-chart4", pieData4, objconfiguracao4);
    }

    if ($("#pie-chart3")[0]) {
        $.plot("#pie-chart3", pieData3, objconfiguracao3);
    }

    if ($("#pie-chart10")[0]) {
        $.plot("#pie-chart10", pieData10, objconfiguracao10);
    }

    if ($("#pie-chart11")[0]) {
        $.plot("#pie-chart11", pieData11, objconfiguracao11);
    }
});
