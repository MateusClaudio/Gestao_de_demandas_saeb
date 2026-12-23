import mask from '@alpinejs/mask'
import Alpine from 'alpinejs';
import ApexCharts from 'apexcharts/full'

window.Alpine = Alpine;
Alpine.plugin(mask)
Alpine.start();

window.ApexCharts = ApexCharts;

import './calendar.js';
import './sideBar.js';