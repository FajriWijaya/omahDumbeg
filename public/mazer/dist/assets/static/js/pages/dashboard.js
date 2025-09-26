
var chartPenjualan = new ApexCharts(
  document.querySelector("#chart-penjualan"),
  {
    annotations: {
      position: "back",
    },
    dataLabels: {
      enabled: false,
    },
    chart: {
      type: "bar",
      height: 300,
    },
    fill: {
      opacity: 1,
    },
    plotOptions: {},
    series: [
      {
        name: "sales",
        data: []
      },
    ],
    colors: "#435ebe",
    xaxis: {
      categories: [
        "Jan",
        "Feb",
        "Mar",
        "Apr",
        "May",
        "Jun",
        "Jul",
        "Aug",
        "Sep",
        "Oct",
        "Nov",
        "Dec",
      ],
    },
  }
)

fetch('')
  .then(response => response.json())
  .then(output => {
    chartPenjualan.updateSeries([{
      name: 'sales',
      data: output
    }]);
  })
  .catch(error => console.error('Error fetching sales data:', error));

chartPenjualan.render()


