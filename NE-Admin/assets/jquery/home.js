
/* =========================================
   DASHBOARD ANALYTICS CHARTS
   Library: ApexCharts
========================================= */

$(document).ready(function () {

    /* =====================================
       THEME HELPERS
    ===================================== */

    function isDarkMode() {
        return $('html').attr('data-skin') === 'dark';
    }

    function getChartColors() {
        return {
            text: isDarkMode() ? '#d4d4d8' : '#697386',
            grid: isDarkMode() ? '#35353a' : '#eceff3',
            separator: isDarkMode() ? '#000000' : '#ffffff'
        };
    }


    /* =====================================
       1. INQUIRIES OVERVIEW - AREA CHART
    ===================================== */

    const inquiriesElement = document.querySelector(
        "#stInquiriesChart"
    );

    if (inquiriesElement && typeof ApexCharts !== 'undefined') {

        const colors = getChartColors();

        const inquiriesOptions = {

            series: [
                {
                    name: 'Total',
                    data: [10, 14, 14, 19, 14, 11, 13]
                },
                {
                    name: 'New',
                    data: [6, 10, 9, 13, 9, 8, 8]
                },
                {
                    name: 'Converted',
                    data: [3, 5, 4, 8, 5, 4, 3]
                }
            ],

            chart: {
                type: 'area',
                height: 270,
                fontFamily: 'inherit',
                foreColor: colors.text,
                toolbar: {
                    show: false
                },
                zoom: {
                    enabled: false
                },
                animations: {
                    enabled: true,
                    speed: 700
                }
            },

            colors: [
                '#dc2626',
                '#52525b',
                '#f59e0b'
            ],

            dataLabels: {
                enabled: false
            },

            stroke: {
                curve: 'smooth',
                width: [2.5, 2, 2]
            },

            fill: {
                type: 'gradient',
                gradient: {
                    shadeIntensity: 1,
                    opacityFrom: 0.20,
                    opacityTo: 0.02,
                    stops: [0, 90, 100]
                }
            },

            markers: {
                size: 3,
                strokeWidth: 2,
                hover: {
                    size: 5
                }
            },

            xaxis: {
                categories: [
                    'Dec 7',
                    'Dec 8',
                    'Dec 9',
                    'Dec 10',
                    'Dec 11',
                    'Dec 12',
                    'Dec 13'
                ],
                axisBorder: {
                    show: false
                },
                axisTicks: {
                    show: false
                },
                labels: {
                    style: {
                        fontSize: '10px'
                    }
                }
            },

            yaxis: {
                min: 0,
                max: 25,
                tickAmount: 5,
                labels: {
                    formatter: function (value) {
                        return Math.round(value);
                    },
                    style: {
                        fontSize: '10px'
                    }
                }
            },

            grid: {
                borderColor: colors.grid,
                strokeDashArray: 3,
                padding: {
                    left: 8,
                    right: 8,
                    top: 0,
                    bottom: 0
                }
            },

            legend: {
                show: false
            },

            tooltip: {
                shared: true,
                intersect: false,
                theme: isDarkMode() ? 'dark' : 'light'
            }
        };

        window.stInquiriesChart = new ApexCharts(
            inquiriesElement,
            inquiriesOptions
        );

        window.stInquiriesChart.render();
    }


    /* =====================================
       2. INQUIRY STATUS - DONUT CHART
    ===================================== */

    const statusElement = document.querySelector(
        "#stInquiryStatusChart"
    );

    if (statusElement && typeof ApexCharts !== 'undefined') {

        const colors = getChartColors();

        const statusOptions = {

            series: [18, 12, 9, 5, 2],

            labels: [
                'New',
                'Contacted',
                'Follow-up',
                'Converted',
                'Lost'
            ],

            chart: {
                type: 'donut',
                height: 270,
                fontFamily: 'inherit',
                foreColor: colors.text,
                toolbar: {
                    show: false
                },
                animations: {
                    enabled: true,
                    speed: 700
                }
            },

            colors: [
                '#F2585F',
                '#FBAE30',
                '#8063F2',
                '#2AB4A1',
                '#1471EF'
            ],

            stroke: {
                show: true,
                width: 2,
                colors: [colors.separator]
            },

            dataLabels: {
                enabled: false
            },

            plotOptions: {
                pie: {
                    expandOnClick: false,
                    donut: {
                        size: '68%',
                        labels: {
                            show: true,

                            name: {
                                show: true,
                                fontSize: '11px',
                                color: colors.text,
                                offsetY: -5
                            },

                            value: {
                                show: false
                            },

                            total: {
                                show: true,
                                showAlways: true,
                                label: 'Total',
                                fontSize: '11px',
                                fontWeight: 500,
                                color: colors.text,

                                formatter: function (w) {
                                    return w.globals.seriesTotals.reduce(
                                        (a, b) => a + b, 0
                                    );
                                }
                            }
                        }
                    }
                }
            },

            legend: {
                show: true,
                position: 'right',
                horizontalAlign: 'center',
                fontSize: '10px',
                fontWeight: 500,

                markers: {
                    width: 8,
                    height: 8,
                    radius: 10
                },

                itemMargin: {
                    vertical: 4
                },

                formatter: function (seriesName, opts) {

                    const value = opts.w.globals.series[opts.seriesIndex];

                    const total = opts.w.globals.seriesTotals.reduce(
                        (a, b) => a + b, 0
                    );

                    const percentage = Math.round(
                        (value / total) * 100
                    );

                    return `${seriesName} &nbsp; ${value} (${percentage}%)`;
                }
            },

            tooltip: {
                theme: isDarkMode() ? 'dark' : 'light',

                y: {
                    formatter: function (value) {
                        return value + ' inquiries';
                    }
                }
            },

            responsive: [
                {
                    breakpoint: 480,
                    options: {
                        chart: {
                            height: 300
                        },
                        legend: {
                            position: 'bottom',
                            horizontalAlign: 'center',
                            fontSize: '10px',
                            itemMargin: {
                                horizontal: 8,
                                vertical: 3
                            }
                        }
                    }
                }
            ]
        };

        window.stInquiryStatusChart = new ApexCharts(
            statusElement,
            statusOptions
        );

        window.stInquiryStatusChart.render();
    }


    /* =====================================
       3. DARK MODE SUPPORT
    ===================================== */

    function updateDashboardChartsTheme() {

        const dark = isDarkMode();
        const colors = getChartColors();

        // ---------------------------------
        // LINE CHART THEME
        // ---------------------------------

        if (window.stInquiriesChart) {

            window.stInquiriesChart.updateOptions({

                theme: {
                    mode: dark ? 'dark' : 'light'
                },

                chart: {
                    foreColor: colors.text
                },

                colors: [
                    '#dc2626',
                    '#52525b',
                    '#f59e0b'
                ],

                grid: {
                    borderColor: colors.grid
                },

                tooltip: {
                    theme: dark ? 'dark' : 'light'
                },

                // Preserve line chart stroke settings
                stroke: {
                    curve: 'smooth',
                    width: [2.5, 2, 2]
                }

            });
        }


        // ---------------------------------
        // DONUT CHART THEME
        // ---------------------------------

        if (window.stInquiryStatusChart) {

            window.stInquiryStatusChart.updateOptions({

                theme: {
                    mode: dark ? 'dark' : 'light'
                },

                chart: {
                    foreColor: colors.text
                },

                tooltip: {
                    theme: dark ? 'dark' : 'light'
                },

                // White in light mode, black in dark mode
                stroke: {
                    show: true,
                    width: 2,
                    colors: [colors.separator]
                },

                plotOptions: {
                    pie: {
                        donut: {
                            labels: {
                                name: {
                                    color: colors.text
                                },

                                total: {
                                    color: colors.text
                                }
                            }
                        }
                    }
                }

            });
        }
    }


    /* =====================================
       4. INITIALIZE THEME + OBSERVER
    ===================================== */

    // Apply current theme immediately after chart creation
    updateDashboardChartsTheme();

    // Detect future theme changes
    const themeObserver = new MutationObserver(function () {

        updateDashboardChartsTheme();

    });

    themeObserver.observe(document.documentElement, {

        attributes: true,
        attributeFilter: ['data-skin']

    });

});
