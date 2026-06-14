// Function to get color array for charts
function getChartColorsArray(chartId) {
    if (null !== document.getElementById(chartId)) {
        var colorsAttr = document.getElementById(chartId).getAttribute("data-colors");
        var colors = JSON.parse(colorsAttr);

        return colors.map(function (color) {
            var colorValue = color.replace(" ", "");
            return -1 === colorValue.indexOf(",") ? getComputedStyle(document.documentElement).getPropertyValue(colorValue) || colorValue : colorValue;
        });
    }
}

// Default chart settings
Chart.defaults.borderColor = "rgba(133, 141, 152, 0.1)";
Chart.defaults.color = "#858d98";

// Bar Chart Creation
var isBarChart = document.getElementById("barChart");
if (isBarChart) {
    var barChartColor = getChartColorsArray("barChart");
    console.log(barChartColor);

    isBarChart.setAttribute("width", isBarChart.parentElement.offsetWidth);

    var barChart = new Chart(isBarChart, {
        type: "bar",
        data: {
            labels: ["January", "February", "March", "April", "May", "June", "July"],
            datasets: [{
                label: "Sales Analytics",
                backgroundColor: barChartColor[0],
                borderColor: barChartColor[0],
                borderWidth: 1,
                hoverBackgroundColor: barChartColor[1],
                hoverBorderColor: barChartColor[1],
                data: [65, 59, 81, 90, 150, 180, 50, 200] // Sample data
            }]
        },
        options: {
            scales: {
                x: {ticks: {font: {family: "Poppins"}}},
                y: {ticks: {font: {family: "Poppins"}}}
            },
            plugins: {legend: {labels: {font: {family: "Poppins"}}}}
        }
    });
}
