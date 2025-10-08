<template>
    <div class="h-full w-full">
      <VueApexCharts 
        type="bar" 
        :height="chartHeight" 
        :options="chartOptions" 
        :series="series" 
      />
    </div>
  </template>
  
  <script setup>
  import VueApexCharts from "vue3-apexcharts";
  import { ref, onMounted, onUnmounted } from 'vue';
  
  // Responsive chart height
  const chartHeight = ref(350);
  
  const updateChartHeight = () => {
    if (window.innerWidth < 768) {
      chartHeight.value = 300;
    } else if (window.innerWidth < 1024) {
      chartHeight.value = 320;
    } else {
      chartHeight.value = 350;
    }
  };
  
  onMounted(() => {
    updateChartHeight();
    window.addEventListener('resize', updateChartHeight);
  });
  
  onUnmounted(() => {
    window.removeEventListener('resize', updateChartHeight);
  });
  
  const series = [
    { name: "Churn", data: [100, 120, 80, 150, 90, 110, 100, 130, 95, 105, 115, 125, 140, 160, 180, 200, 220, 240, 260, 280] },
    { name: "Downgrades", data: [200, 250, 300, 180, 220, 190, 775, 200, 180, 160, 140, 120, 100, 80, 60, 40, 20, 0, 0, 0] },
    { name: "Existing", data: [2000, 2200, 2400, 2600, 2800, 3000, 10000, 3200, 3400, 3600, 3800, 4000, 4200, 4400, 4600, 4800, 5000, 5200, 5400, 5600] },
    { name: "Reactivations", data: [500, 600, 700, 800, 900, 1000, 10000, 1200, 1300, 1400, 1500, 1600, 1700, 1800, 1900, 2000, 2100, 2200, 2300, 2400] },
    { name: "Upgrades", data: [800, 1000, 1200, 1400, 1600, 1800, 13000, 2000, 2200, 2400, 2600, 2800, 3000, 3200, 3400, 3600, 3800, 4000, 4200, 4400] },
    { name: "New MRR", data: [1000, 1200, 1400, 1600, 1800, 2000, 14775, 2200, 2400, 2600, 2800, 3000, 3200, 3400, 3600, 3800, 4000, 4200, 4400, 4600] },
  ];
  
  const chartOptions = {
    chart: {
      type: 'bar',
      stacked: true,
      background: 'transparent',
      toolbar: { show: false },
      fontFamily: 'Inter, sans-serif',
    },
    plotOptions: {
      bar: {
        borderRadius: 0,
        columnWidth: '60%',
      },
    },
    dataLabels: { enabled: false },
    colors: ['#EC4899', '#A855F7', '#3B82F6', '#06B6D4', '#10B981', '#EF4444'],
    xaxis: {
      categories: ['1 Jan', '2 Jan', '3 Jan', '4 Jan', '5 Jan', '6 Jan', '7 Jan', '8 Jan', '9 Jan', '10 Jan', '11 Jan', '12 Jan', '13 Jan', '14 Jan', '15 Jan', '16 Jan', '17 Jan', '18 Jan', '19 Jan', '20 Jan'],
      labels: { 
        style: { 
          colors: '#9CA3AF',
          fontSize: window.innerWidth < 768 ? '10px' : '12px',
          fontFamily: 'Inter, sans-serif'
        },
        rotate: window.innerWidth < 768 ? -90 : -45,
        maxHeight: window.innerWidth < 768 ? 60 : 80
      },
    },
    yaxis: {
      min: 0,
      labels: { 
        style: { 
          colors: '#9CA3AF',
          fontSize: window.innerWidth < 768 ? '10px' : '12px',
          fontFamily: 'Inter, sans-serif'
        },
        formatter: function (val) {
          return (val / 1000) + 'k';
        }
      },
    },
    tooltip: {
      theme: 'dark',
      style: {
        fontSize: '12px',
        fontFamily: 'Inter, sans-serif'
      },
      custom: function({series, seriesIndex, dataPointIndex, w}) {
        const date = w.globals.labels[dataPointIndex];
        const total = series.reduce((sum, s) => sum + s[dataPointIndex], 0);
        return `
          <div class="bg-gray-800 border border-gray-600 rounded-lg p-4 shadow-lg" style="min-width: 280px; width: 320px;">
            <div class="text-white font-semibold mb-2">MRR Breakdown</div>
            <div class="text-gray-300 text-sm mb-3">${date} 2024</div>
            <div class="space-y-1">
              <div class="flex justify-between items-center">
                <span class="text-red-400">New MRR:</span>
                <span class="text-white">$${series[5][dataPointIndex].toLocaleString()}</span>
              </div>
              <div class="flex justify-between items-center">
                <span class="text-green-400">Upgrades:</span>
                <span class="text-white">$${series[4][dataPointIndex].toLocaleString()}</span>
              </div>
              <div class="flex justify-between items-center">
                <span class="text-cyan-400">Reactivations:</span>
                <span class="text-white">$${series[3][dataPointIndex].toLocaleString()}</span>
              </div>
              <div class="flex justify-between items-center">
                <span class="text-blue-400">Existing:</span>
                <span class="text-white">$${series[2][dataPointIndex].toLocaleString()}</span>
              </div>
              <div class="flex justify-between items-center">
                <span class="text-purple-400">Downgrades:</span>
                <span class="text-white">$${series[1][dataPointIndex].toLocaleString()}</span>
              </div>
              <div class="flex justify-between items-center">
                <span class="text-pink-400">Churn:</span>
                <span class="text-white">$${series[0][dataPointIndex].toLocaleString()}</span>
              </div>
              <div class="border-t border-gray-600 pt-2 mt-2">
                <div class="flex justify-between items-center">
                  <span class="text-gray-300">ARPU:</span>
                  <span class="text-white">$10</span>
                </div>
                <div class="flex justify-between items-center font-semibold">
                  <span class="text-white">NET MRR:</span>
                  <span class="text-white">$${total.toLocaleString()}</span>
                </div>
              </div>
            </div>
          </div>
        `;
      }
    },
    legend: {
      position: 'top',
      horizontalAlign: window.innerWidth < 768 ? 'center' : 'right',
      labels: { 
        colors: '#E0E1EC',
        useSeriesColors: false,
        fontSize: window.innerWidth < 768 ? '10px' : '12px',
      },
      markers: {
        width: 4,
        height: 4,
        shape: 'circle'
      }
    },
    grid: { 
      borderColor: '#374151',
      strokeDashArray: 3,
      xaxis: {
        lines: {
          show: false
        }
      },
      yaxis: {
        lines: {
          show: true
        }
      }
    },
    stroke: {
      width: 0
    }
  };
  </script>
  