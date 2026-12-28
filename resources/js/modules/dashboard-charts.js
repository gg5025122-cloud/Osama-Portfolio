export async function initDashboardCharts() {

    const dataElement = document.getElementById(
        'dashboard-chart-data'
    );

    const shell = document.getElementById(
        'dashboard-shell'
    );

    if (!dataElement || !shell) {
        return;
    }

    try {

        const { default: Chart } = await import(
            'chart.js/auto'
        );

        const data = JSON.parse(
            dataElement.textContent
        );

        const styles = getComputedStyle(shell);

        const textColor = styles
            .getPropertyValue('--dash-muted')
            .trim();

        const borderColor = styles
            .getPropertyValue('--dash-border')
            .trim();

        const reduceMotion = window.matchMedia(
            '(prefers-reduced-motion: reduce)'
        ).matches;

        const activityCanvas = document.getElementById(
            'portfolio-activity-chart'
        );

        // Portfolio Activity
        if (activityCanvas) {

            new Chart(activityCanvas, {

                type: 'bar',

                data: {

                    labels: data.activity.labels,

                    datasets: [

                        {
                            label: data.translations?.projects ?? 'Projects',
                            data: data.activity.projects,
                            backgroundColor: '#6366f1',
                            hoverBackgroundColor: '#4f46e5',
                            borderRadius: 2,
                            borderSkipped: false,
                            maxBarThickness: 28,
                        },

                        {
                            label: data.translations?.messages ?? 'Messages',
                            data: data.activity.messages,
                            backgroundColor: '#78716c',
                            hoverBackgroundColor: '#57534e',
                            borderRadius: 2,
                            borderSkipped: false,
                            maxBarThickness: 28,
                        },

                    ],

                },

                options: {

                    responsive: true,

                    maintainAspectRatio: false,

                    animation: reduceMotion
                        ? false
                        : { duration: 500 },

                    interaction: {
                        mode: 'index',
                        intersect: false,
                    },

                    plugins: {

                        tooltip: {
                            rtl: document.documentElement.dir === 'rtl',
                            textDirection: document.documentElement.dir,
                        },

                        legend: {
                            rtl: document.documentElement.dir === 'rtl',
                            textDirection: document.documentElement.dir,
                            position: 'bottom',
                            labels: {
                                color: textColor,
                                usePointStyle: true,
                                padding: 18,
                            },
                        },

                    },

                    scales: {

                        x: {
                            grid: {
                                display: false,
                            },
                            ticks: {
                                color: textColor,
                            },
                        },

                        y: {
                            beginAtZero: true,
                            grid: {
                                color: borderColor,
                            },
                            ticks: {
                                color: textColor,
                                precision: 0,
                            },
                        },

                    },

                },

            });

        }

        const distributionCanvas =
            document.getElementById(
                'project-distribution-chart'
            );

        // Project Distribution
        if (distributionCanvas) {

            const colors = [
                '#6366f1',
                '#22d3ee',
                '#3b82f6',
                '#1e40af',
                '#06b6d4',
                '#93c5fd',
                '#818cf8',
            ];

            new Chart(distributionCanvas, {

                type: 'doughnut',

                data: {

                    labels: data.distribution.labels,

                    datasets: [
                        {
                            data: data.distribution.values,

                            backgroundColor:
                                data.distribution.values.map(
                                    (_, index) =>
                                        colors[index % colors.length]
                                ),

                            borderWidth: 0,

                            hoverOffset: 6,
                        },
                    ],

                },

                options: {

                    responsive: true,

                    maintainAspectRatio: false,

                    cutout: '72%',

                    animation: reduceMotion
                        ? false
                        : { duration: 500 },

                    plugins: {

                        tooltip: {
                            rtl: document.documentElement.dir === 'rtl',
                            textDirection: document.documentElement.dir,
                        },

                        legend: {
                            rtl: document.documentElement.dir === 'rtl',
                            textDirection: document.documentElement.dir,
                            position: 'bottom',
                            labels: {
                                color: textColor,
                                usePointStyle: true,
                                padding: 16,
                            },
                        },

                    },

                },

            });

        }

    } catch (error) {

        console.error(
            'Dashboard charts could not be loaded.',
            error
        );

        const feedback = document.getElementById(
            'dashboard-chart-error'
        );

        if (feedback) {

            feedback.hidden = false;

            feedback.textContent =
                feedback.dataset.message || 'Charts could not be loaded.';

        }

    }

}


// ========================================
// Update Chart Colors When Theme Changes
// ========================================

export async function updateDashboardChartTheme() {

    const shell = document.getElementById(
        'dashboard-shell'
    );

    const activityCanvas = document.getElementById(
        'portfolio-activity-chart'
    );

    const distributionCanvas = document.getElementById(
        'project-distribution-chart'
    );

    if (!shell || (!activityCanvas && !distributionCanvas)) {
        return;
    }

    try {

        const { default: Chart } = await import(
            'chart.js/auto'
        );

        const styles = getComputedStyle(shell);

        const textColor = styles
            .getPropertyValue('--dash-muted')
            .trim();

        const borderColor = styles
            .getPropertyValue('--dash-border')
            .trim();

        // Update activity chart.
        if (activityCanvas) {

            const activity = Chart.getChart(
                activityCanvas
            );

            if (activity) {

                activity.options.plugins.legend.labels.color =
                    textColor;

                activity.options.scales.x.ticks.color =
                    textColor;

                activity.options.scales.y.ticks.color =
                    textColor;

                activity.options.scales.y.grid.color =
                    borderColor;

                activity.update('none');

            }

        }

        // Update distribution chart.
        if (distributionCanvas) {

            const distribution = Chart.getChart(
                distributionCanvas
            );

            if (distribution) {

                distribution.options.plugins.legend.labels.color =
                    textColor;

                distribution.update('none');

            }

        }

    } catch (error) {

        console.error(
            'Could not update chart theme.',
            error
        );

    }

}
