<?php
/**
 * Plugin Name:       IT ROI Calculator
 * Plugin URI:        https://github.com/khushbooyd-coder/it-roi-calculator
 * Description:       Adds an interactive IT ROI Calculator shortcode [it_roi_calculator] with four tabs: Cloud Migration, Security, Productivity & Automation, and SaaS Consolidation. Add your own company name and contact URL in the plugin settings.
 * Version:           1.0.0
 * Requires at least: 5.8
 * Requires PHP:      7.4
 * Author:            Khushboo
 * License:           GPL-2.0+
 * Text Domain:       it-roi-calculator
 */

if ( ! defined( 'ABSPATH' ) ) exit;

function render_it_roi_calculator() {
    ob_start();
    ?>
    <div class="roi-wrap" id="cresco-roi-root">
        <div class="roi-header">
            <div class="roi-eyebrow"><?php echo esc_html( apply_filters( 'it_roi_calculator_company_name', get_option( 'it_roi_company_name', get_bloginfo('name') ) ) ); ?></div>
            <div class="roi-title"><?php echo esc_html( apply_filters( 'it_roi_calculator_title', get_option( 'it_roi_title', 'IT ROI Calculators' ) ) ); ?></div>
            <div class="roi-subtitle"><?php echo esc_html( apply_filters( 'it_roi_calculator_subtitle', get_option( 'it_roi_subtitle', 'Estimate the value of your technology investments' ) ) ); ?></div>
            <div class="cresco-tabs-container"></div>
        </div>
        <div class="calc-body">
            <div id="cresco-dynamic-calculator-target"></div>
            <p class="disclaimer">
                Results are estimates based on industry averages and provided inputs.<br>
                Actual savings may vary. Contact Cresco International for a tailored assessment.
            </p>
        </div>
    </div>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/lykmapipo/themify-icons@0.1.2/css/themify-icons.css">

    <style>
      @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=DM+Serif+Display&display=swap');

      /* Kill Elementor widget constraints */
      .elementor-widget-shortcode,
      .elementor-widget-shortcode .elementor-widget-container,
      .elementor-text-editor {
        width: 100% !important;
        max-width: 100% !important;
        display: block !important;
        padding: 0 !important;
        margin: 0 !important;
      }

      /* Nuke any stray <p> tags Elementor or WP injects around our widget */
      #cresco-roi-root p:empty,
      .elementor-widget-shortcode p:empty,
      .elementor-widget-shortcode > .elementor-widget-container > p:not(.disclaimer) {
        display: none !important;
        height: 0 !important;
        margin: 0 !important;
        padding: 0 !important;
      }

      #cresco-dynamic-calculator-target { width: 100% !important; display: block !important; clear: both !important; }

      .roi-wrap {
        font-family: 'DM Sans', sans-serif !important;
        background: #F8FAFB !important;
        padding-bottom: 3rem !important;
        color: #0A2342 !important;
        width: 100% !important;
        max-width: 100% !important;
        box-sizing: border-box !important;
        display: block !important;
        clear: both !important;
      }
      .roi-wrap * { box-sizing: border-box !important; }
      .roi-header {
        background: #0A2342 !important;
        padding: 2.5rem 2rem 2rem !important;
        text-align: center !important;
        position: relative !important;
        overflow: hidden !important;
        width: 100% !important;
        display: block !important;
      }
      .roi-eyebrow { font-size: 11px !important; letter-spacing: 2.5px !important; text-transform: uppercase !important; color: rgba(255,255,255,0.5) !important; margin-bottom: 0.5rem !important; }
      .roi-title { font-family: 'DM Serif Display', serif !important; font-size: 2rem !important; font-weight: 400 !important; color: #fff !important; line-height: 1.2 !important; }
      .roi-subtitle { font-size: 14px !important; color: rgba(255,255,255,0.55) !important; margin-top: 0.5rem !important; }

      .cresco-tabs-container {
        display: block !important;
        width: 100% !important;
        margin: 1.5rem auto 0 !important;
        max-width: 780px !important;
      }
      .cresco-tabs-inner {
        display: flex !important;
        flex-direction: row !important;
        flex-wrap: nowrap !important;
        justify-content: space-between !important;
        align-items: center !important;
        background: rgba(255,255,255,0.06) !important;
        border-radius: 8px !important;
        padding: 6px !important;
        gap: 6px !important;
        width: 100% !important;
      }
      .tab-btn {
        flex: 1 !important;
        display: inline-flex !important;
        flex-direction: column !important;
        align-items: center !important;
        justify-content: center !important;
        padding: 0.8rem 0.25rem !important;
        font-family: 'DM Sans', sans-serif !important;
        font-size: 13px !important;
        font-weight: 500 !important;
        color: rgba(255,255,255,0.65) !important;
        background: none !important;
        border: none !important;
        border-radius: 6px !important;
        cursor: pointer !important;
        transition: all 0.2s !important;
        line-height: 1.3 !important;
        text-align: center !important;
      }
      .tab-btn i { display: block !important; font-size: 16px !important; margin-bottom: 4px !important; }
      .tab-btn:hover { color: rgba(255,255,255,0.9) !important; background: rgba(255,255,255,0.08) !important; }
      .tab-btn.active { background: #fff !important; color: #0A2342 !important; font-weight: 600 !important; }

      .calc-body { max-width: 1040px !important; margin: 0 auto !important; padding: 2rem 1.5rem 0 !important; display: block !important; width: 100% !important; }

      .calc-grid {
        display: flex !important;
        flex-direction: row !important;
        flex-wrap: nowrap !important;
        justify-content: space-between !important;
        align-items: start !important;
        gap: 2rem !important;
        width: 100% !important;
        max-width: 1040px !important;
      }
      .calc-grid > .panel {
        flex: 1 1 50% !important;
        width: 48% !important;
        max-width: 50% !important;
        min-width: 290px !important;
        box-sizing: border-box !important;
        display: block !important;
        background: #fff !important;
        border: 1px solid #CFD8DC !important;
        border-radius: 12px !important;
        padding: 1.5rem !important;
        box-shadow: 0 2px 4px rgba(0,0,0,0.02) !important;
      }
      .calc-grid > .results-panel {
        flex: 1 1 50% !important;
        width: 48% !important;
        max-width: 50% !important;
        min-width: 290px !important;
        box-sizing: border-box !important;
        display: block !important;
        background: #0A2342 !important;
        border-radius: 12px !important;
        padding: 1.5rem !important;
        color: #fff !important;
        box-shadow: 0 4px 6px rgba(0,0,0,0.05) !important;
      }

      @media (max-width: 820px) {
        .cresco-tabs-inner { flex-wrap: wrap !important; }
        .tab-btn { flex: 1 1 45% !important; font-size: 11px !important; }
        .calc-grid { display: flex !important; flex-direction: column !important; gap: 1.5rem !important; }
        .calc-grid > .panel, .calc-grid > .results-panel { width: 100% !important; max-width: 100% !important; flex: 1 1 100% !important; }
      }

      .panel-title { font-size: 11px; font-weight: 600; letter-spacing: 1.5px; text-transform: uppercase; color: #546E7A; margin-bottom: 1.25rem; display: block !important; }
      .field { margin-bottom: 1.1rem; display: block !important; }
      .field label { display: flex !important; justify-content: space-between !important; font-size: 13px; font-weight: 500; color: #0A2342; margin-bottom: 6px; }
      .field label span { font-weight: 600; color: #1565C0; }
      .field input[type=range] { width: 100% !important; accent-color: #1565C0; cursor: pointer; display: block !important; margin: 0; }

      .result-main { text-align: center; padding: 1rem 0 1.25rem; border-bottom: 1px solid rgba(255,255,255,0.12); margin-bottom: 1.25rem; }
      .result-label { font-size: 11px; letter-spacing: 1.5px; text-transform: uppercase; color: rgba(255,255,255,0.5); margin-bottom: 0.4rem; }
      .result-value { font-family: 'DM Serif Display', serif; font-size: 2.75rem; font-weight: 400; color: #63D2FF; line-height: 1; }
      .result-sub { font-size: 12px; color: rgba(255,255,255,0.4); margin-top: 4px; }

      .metrics-grid { display: grid !important; grid-template-columns: 1fr 1fr !important; gap: 10px !important; margin-bottom: 1.25rem; }
      .metric-card { background: rgba(255,255,255,0.06) !important; border-radius: 8px !important; padding: 10px 12px !important; display: block !important; }
      .metric-label { font-size: 11px; color: rgba(255,255,255,0.45); margin-bottom: 3px; }
      .metric-val { font-size: 16px; font-weight: 600; color: #fff; }
      .metric-val.positive { color: #69F0AE; }
      .metric-val.warning  { color: #FFD740; }
      .metric-val.negative { color: #FF5252; }

      .bar-row { margin-bottom: 12px; display: block !important; }
      .bar-label-row { display: flex !important; justify-content: space-between !important; font-size: 12px; color: rgba(255,255,255,0.6); margin-bottom: 4px; }
      .bar-track { height: 6px; background: rgba(255,255,255,0.1); border-radius: 3px; overflow: hidden; }
      .bar-fill { height: 100%; border-radius: 3px; transition: width 0.4s ease; }

      .cta-box { background: rgba(21,101,192,0.3) !important; border: 1px solid rgba(99,210,255,0.15) !important; border-radius: 8px !important; padding: 14px !important; text-align: center; margin-top: 1.25rem; display: block !important; }
      .cta-text { font-size: 12px; color: rgba(255,255,255,0.7); margin-bottom: 10px; }
      .cta-btn { display: inline-block !important; background: #63D2FF !important; color: #0A2342 !important; font-family: 'DM Sans', sans-serif; font-size: 12px; font-weight: 600; padding: 8px 20px; border-radius: 6px; text-decoration: none; transition: opacity 0.15s; }
      .cta-btn:hover { opacity: 0.9; }
      .disclaimer { font-size: 11px; color: #546E7A; text-align: center; margin-top: 2rem; line-height: 1.6; }
    </style>

    <script>
    (function() {
        function initCrescoCalculator() {
            const root      = document.getElementById('cresco-roi-root');
            const container = document.getElementById('cresco-dynamic-calculator-target');
            if (!root || !container) return;
            if (container.getAttribute('data-initialized') === 'true') return;
            container.setAttribute('data-initialized', 'true');

            // Build tabs via JS so <p> injection cannot affect them
            const tabsContainer = root.querySelector('.cresco-tabs-container');
            const tabDefs = [
                { key: 'cloud',        icon: 'ti-cloud',        label: 'Cloud Migration' },
                { key: 'security',     icon: 'ti-shield',       label: 'Security' },
                { key: 'productivity', icon: 'ti-bolt',         label: 'Productivity & Automation' },
                { key: 'saas',         icon: 'ti-layout-grid2', label: 'SaaS Consolidation' },
            ];
            const tabsInner = document.createElement('div');
            tabsInner.className = 'cresco-tabs-inner';
            tabDefs.forEach(function(t, idx) {
                const btn = document.createElement('button');
                btn.className = 'tab-btn' + (idx === 0 ? ' active' : '');
                btn.setAttribute('data-tab', t.key);
                btn.innerHTML = '<i class="ti ' + t.icon + '"></i>' + t.label;
                tabsInner.appendChild(btn);
            });
            tabsContainer.innerHTML = '';
            tabsContainer.appendChild(tabsInner);

            let currentTab = 'cloud';

            const state = {
                cloud:        { servers: 50, avgCost: 8000, util: 35, staff: 3, staffSalary: 95000, cloudDiscount: 30 },
                security:     { employees: 200, breachProb: 30, breachCost: 150000, complianceFines: 50000, securityBudget: 80000, downtime: 24, hourlyRevenue: 5000 },
                productivity: { employees: 100, avgSalary: 65000, hoursWasted: 5, ticketVol: 200, ticketCost: 45, automationPct: 40, toolCost: 50000 },
                saas:         { licenses: 150, avgLicenseCost: 120, redundantApps: 8, shadowIT: 20, shadowCostPer: 800, consolidationPct: 35, newPlatformCost: 60000 }
            };

            const fmt    = (n) => (n < 0 ? '-' : '') + '$' + Math.abs(Math.round(n)).toLocaleString();
            const fmtK   = (n) => { const sign = n < 0 ? '-' : ''; const absN = Math.abs(n); if (absN >= 1000000) return sign + '$' + (absN/1000000).toFixed(1) + 'M'; if (absN >= 1000) return sign + '$' + Math.round(absN/1000) + 'K'; return sign + '$' + Math.round(absN).toLocaleString(); };
            const pct    = (n) => Math.round(n) + '%';
            const getPct = (val, max) => max > 0 ? Math.min(100, Math.round((val/max)*100)) : 0;

            function renderCloud() {
                const d = state.cloud;
                const annualHardware = d.servers * d.avgCost;
                const utilizationWaste = annualHardware * ((100 - d.util) / 100);
                const staffCost = d.staff * d.staffSalary * 1.3;
                const totalOnPrem = annualHardware + staffCost + (annualHardware * 0.15);
                const cloudBase = totalOnPrem * (1 - d.cloudDiscount / 100);
                const savings = totalOnPrem - cloudBase;
                const roi = (savings / cloudBase) * 100;
                const payback = savings > 0 ? cloudBase / 12 / (savings / 12) : 0;
                return `<div class="calc-grid">
                    <div class="panel">
                        <div class="panel-title">Current Infrastructure</div>
                        <div class="field"><label>Physical / virtual servers <span>${d.servers}</span></label><input type="range" min="5" max="500" data-key="servers" value="${d.servers}"></div>
                        <div class="field"><label>Avg annual cost per server <span>${fmt(d.avgCost)}</span></label><input type="range" min="1000" max="30000" step="500" data-key="avgCost" value="${d.avgCost}"></div>
                        <div class="field"><label>Average utilization rate <span>${d.util}%</span></label><input type="range" min="10" max="90" data-key="util" value="${d.util}"></div>
                        <div class="field"><label>IT staff managing infra <span>${d.staff}</span></label><input type="range" min="1" max="20" data-key="staff" value="${d.staff}"></div>
                        <div class="field"><label>Avg IT staff salary (fully-loaded) <span>${fmt(d.staffSalary)}</span></label><input type="range" min="50000" max="200000" step="5000" data-key="staffSalary" value="${d.staffSalary}"></div>
                        <div class="field"><label>Expected cloud cost reduction <span>${d.cloudDiscount}%</span></label><input type="range" min="10" max="60" data-key="cloudDiscount" value="${d.cloudDiscount}"></div>
                    </div>
                    <div class="results-panel">
                        <div class="panel-title" style="color:rgba(255,255,255,0.45)">3-Year Projection</div>
                        <div class="result-main">
                            <div class="result-label">Estimated Annual Savings</div>
                            <div class="result-value" style="color:${savings>=0?'#63D2FF':'#FF5252'}">${fmtK(savings)}</div>
                            <div class="result-sub">vs. current on-prem spend</div>
                        </div>
                        <div class="metrics-grid">
                            <div class="metric-card"><div class="metric-label">3-Year ROI</div><div class="metric-val ${roi>0?'positive':'negative'}">${pct(roi*3)}</div></div>
                            <div class="metric-card"><div class="metric-label">Payback Period</div><div class="metric-val positive">${payback<=0?'N/A':(payback<1?'< 1 mo':Math.round(payback)+' mos')}</div></div>
                            <div class="metric-card"><div class="metric-label">On-Prem Annual Cost</div><div class="metric-val">${fmtK(totalOnPrem)}</div></div>
                            <div class="metric-card"><div class="metric-label">Utilization Waste</div><div class="metric-val warning">${fmtK(utilizationWaste)}</div></div>
                        </div>
                        <div class="bar-row"><div class="bar-label-row"><span>Hardware &amp; licenses</span><span>${fmtK(annualHardware)}</span></div><div class="bar-track"><div class="bar-fill" style="width:${getPct(annualHardware,totalOnPrem)}%;background:#63D2FF"></div></div></div>
                        <div class="bar-row"><div class="bar-label-row"><span>Staff overhead</span><span>${fmtK(staffCost)}</span></div><div class="bar-track"><div class="bar-fill" style="width:${getPct(staffCost,totalOnPrem)}%;background:#7986CB"></div></div></div>
                        <div class="bar-row"><div class="bar-label-row"><span>Maintenance (est. 15%)</span><span>${fmtK(annualHardware*0.15)}</span></div><div class="bar-track"><div class="bar-fill" style="width:${getPct(annualHardware*0.15,totalOnPrem)}%;background:#4FC3F7"></div></div></div>
                        <div class="cta-box"><div class="cta-text">Ready to see these savings in your environment?</div><a href="<?php echo esc_url( get_option( 'it_roi_cta_url', '#contact' ) ); ?>" class="cta-btn" target="_blank" rel="noopener"><?php echo esc_html( get_option( 'it_roi_cta_text', 'Talk to an Advisor →' ) ); ?></a></div>
                    </div>
                </div>`;
            }

            function renderSecurity() {
                const d = state.security;
                const annualizedBreachRisk   = (d.breachProb/100) * d.breachCost;
                const annualizedDowntimeCost = (d.breachProb/100) * d.downtime * d.hourlyRevenue;
                const annualizedCompliance   = (d.breachProb/100) * d.complianceFines;
                const totalRisk  = annualizedBreachRisk + annualizedDowntimeCost + annualizedCompliance;
                const riskSaved  = totalRisk * 0.75;
                const netBenefit = riskSaved - d.securityBudget;
                const roi        = d.securityBudget > 0 ? (netBenefit / d.securityBudget) * 100 : 0;
                return `<div class="calc-grid">
                    <div class="panel">
                        <div class="panel-title">Organization Profile</div>
                        <div class="field"><label>Number of employees <span>${d.employees}</span></label><input type="range" min="10" max="5000" step="10" data-key="employees" value="${d.employees}"></div>
                        <div class="field"><label>Estimated breach probability (annual) <span>${d.breachProb}%</span></label><input type="range" min="5" max="80" data-key="breachProb" value="${d.breachProb}"></div>
                        <div class="field"><label>Estimated breach remediation cost <span>${fmtK(d.breachCost)}</span></label><input type="range" min="10000" max="2000000" step="10000" data-key="breachCost" value="${d.breachCost}"></div>
                        <div class="field"><label>Potential regulatory fines <span>${fmtK(d.complianceFines)}</span></label><input type="range" min="0" max="500000" step="5000" data-key="complianceFines" value="${d.complianceFines}"></div>
                        <div class="field"><label>Revenue lost per hour of downtime <span>${fmtK(d.hourlyRevenue)}</span></label><input type="range" min="500" max="100000" step="500" data-key="hourlyRevenue" value="${d.hourlyRevenue}"></div>
                        <div class="field"><label>Downtime hours per incident (est.) <span>${d.downtime}h</span></label><input type="range" min="1" max="168" data-key="downtime" value="${d.downtime}"></div>
                        <div class="field"><label>Annual security investment <span>${fmtK(d.securityBudget)}</span></label><input type="range" min="10000" max="500000" step="5000" data-key="securityBudget" value="${d.securityBudget}"></div>
                    </div>
                    <div class="results-panel">
                        <div class="panel-title" style="color:rgba(255,255,255,0.45)">Risk-Adjusted Value</div>
                        <div class="result-main">
                            <div class="result-label">Net Annual Benefit</div>
                            <div class="result-value" style="color:${netBenefit>=0?'#69F0AE':'#FF5252'}">${fmtK(netBenefit)}</div>
                            <div class="result-sub">after security investment</div>
                        </div>
                        <div class="metrics-grid">
                            <div class="metric-card"><div class="metric-label">Security ROI</div><div class="metric-val ${roi>0?'positive':'negative'}">${pct(roi)}</div></div>
                            <div class="metric-card"><div class="metric-label">Annualized Risk</div><div class="metric-val warning">${fmtK(totalRisk)}</div></div>
                            <div class="metric-card"><div class="metric-label">Risk Mitigated (75%)</div><div class="metric-val positive">${fmtK(riskSaved)}</div></div>
                            <div class="metric-card"><div class="metric-label">Security Budget</div><div class="metric-val">${fmtK(d.securityBudget)}</div></div>
                        </div>
                        <div class="bar-row"><div class="bar-label-row"><span>Breach remediation</span><span>${fmtK(annualizedBreachRisk)}</span></div><div class="bar-track"><div class="bar-fill" style="width:${getPct(annualizedBreachRisk,totalRisk)}%;background:#FF5252"></div></div></div>
                        <div class="bar-row"><div class="bar-label-row"><span>Downtime losses</span><span>${fmtK(annualizedDowntimeCost)}</span></div><div class="bar-track"><div class="bar-fill" style="width:${getPct(annualizedDowntimeCost,totalRisk)}%;background:#FFD740"></div></div></div>
                        <div class="bar-row"><div class="bar-label-row"><span>Regulatory fines</span><span>${fmtK(annualizedCompliance)}</span></div><div class="bar-track"><div class="bar-fill" style="width:${getPct(annualizedCompliance,totalRisk)}%;background:#FF8A65"></div></div></div>
                        <div class="cta-box"><div class="cta-text">Ready to see these savings in your environment?</div><a href="<?php echo esc_url( get_option( 'it_roi_cta_url', '#contact' ) ); ?>" class="cta-btn" target="_blank" rel="noopener"><?php echo esc_html( get_option( 'it_roi_cta_text', 'Talk to an Advisor →' ) ); ?></a></div>
                    </div>
                </div>`;
            }

            function renderProductivity() {
                const d = state.productivity;
                const hourlyRate       = d.avgSalary / 2080;
                const annualWaste      = d.employees * d.hoursWasted * 52 * hourlyRate;
                const ticketSavings    = d.ticketVol * 12 * d.ticketCost * (d.automationPct / 100);
                const productivityGain = annualWaste * (d.automationPct / 100);
                const totalGain        = productivityGain + ticketSavings;
                const netROI           = totalGain - d.toolCost;
                const roiPct           = d.toolCost > 0 ? (netROI / d.toolCost) * 100 : 0;
                const paybackMonths    = totalGain > 0 ? (d.toolCost / (totalGain / 12)) : 0;
                return `<div class="calc-grid">
                    <div class="panel">
                        <div class="panel-title">Workforce &amp; Processes</div>
                        <div class="field"><label>Total employees <span>${d.employees}</span></label><input type="range" min="10" max="2000" step="10" data-key="employees" value="${d.employees}"></div>
                        <div class="field"><label>Avg annual salary <span>${fmt(d.avgSalary)}</span></label><input type="range" min="30000" max="200000" step="5000" data-key="avgSalary" value="${d.avgSalary}"></div>
                        <div class="field"><label>Manual task waste / week <span>${d.hoursWasted}h</span></label><input type="range" min="1" max="20" data-key="hoursWasted" value="${d.hoursWasted}"></div>
                        <div class="field"><label>Monthly help-desk tickets <span>${d.ticketVol}</span></label><input type="range" min="10" max="2000" step="10" data-key="ticketVol" value="${d.ticketVol}"></div>
                        <div class="field"><label>Cost per ticket (avg) <span>${fmt(d.ticketCost)}</span></label><input type="range" min="10" max="250" data-key="ticketCost" value="${d.ticketCost}"></div>
                        <div class="field"><label>Automation &amp; efficiency gain <span>${d.automationPct}%</span></label><input type="range" min="10" max="80" data-key="automationPct" value="${d.automationPct}"></div>
                        <div class="field"><label>Annual tool / solution cost <span>${fmtK(d.toolCost)}</span></label><input type="range" min="5000" max="500000" step="5000" data-key="toolCost" value="${d.toolCost}"></div>
                    </div>
                    <div class="results-panel">
                        <div class="panel-title" style="color:rgba(255,255,255,0.45)">Productivity Value</div>
                        <div class="result-main">
                            <div class="result-label">Net Annual Gain</div>
                            <div class="result-value" style="color:${netROI>=0?'#69F0AE':'#FF5252'}">${fmtK(netROI)}</div>
                            <div class="result-sub">after solution cost</div>
                        </div>
                        <div class="metrics-grid">
                            <div class="metric-card"><div class="metric-label">ROI</div><div class="metric-val ${roiPct>0?'positive':'negative'}">${pct(roiPct)}</div></div>
                            <div class="metric-card"><div class="metric-label">Payback</div><div class="metric-val positive">${paybackMonths<=0?'N/A':(paybackMonths<1?'< 1 mo':Math.round(paybackMonths)+' mos')}</div></div>
                            <div class="metric-card"><div class="metric-label">Productivity Freed</div><div class="metric-val positive">${fmtK(productivityGain)}</div></div>
                            <div class="metric-card"><div class="metric-label">Ticket Savings</div><div class="metric-val positive">${fmtK(ticketSavings)}</div></div>
                        </div>
                        <div class="bar-row"><div class="bar-label-row"><span>Time &amp; productivity gain</span><span>${fmtK(productivityGain)}</span></div><div class="bar-track"><div class="bar-fill" style="width:${getPct(productivityGain,totalGain+1)}%;background:#69F0AE"></div></div></div>
                        <div class="bar-row"><div class="bar-label-row"><span>Ticket deflection savings</span><span>${fmtK(ticketSavings)}</span></div><div class="bar-track"><div class="bar-fill" style="width:${getPct(ticketSavings,totalGain+1)}%;background:#63D2FF"></div></div></div>
                        <div class="bar-row"><div class="bar-label-row"><span>Annual tool investment</span><span>${fmtK(d.toolCost)}</span></div><div class="bar-track"><div class="bar-fill" style="width:${getPct(d.toolCost,totalGain+1)}%;background:#FF8A65"></div></div></div>
                        <div class="cta-box"><div class="cta-text">Ready to see these savings in your environment?</div><a href="<?php echo esc_url( get_option( 'it_roi_cta_url', '#contact' ) ); ?>" class="cta-btn" target="_blank" rel="noopener"><?php echo esc_html( get_option( 'it_roi_cta_text', 'Talk to an Advisor →' ) ); ?></a></div>
                    </div>
                </div>`;
            }

            function renderSaaS() {
                const d = state.saas;
                const annualLicenses       = d.licenses * d.avgLicenseCost * 12;
                const redundantCost        = d.redundantApps * 5000;
                const shadowITCost         = d.shadowIT * d.shadowCostPer;
                const totalCurrentSpend    = annualLicenses + redundantCost + shadowITCost;
                const savedByConsolidation = totalCurrentSpend * (d.consolidationPct / 100);
                const netSaving            = savedByConsolidation - d.newPlatformCost;
                const roi                  = d.newPlatformCost > 0 ? (netSaving / d.newPlatformCost) * 100 : 0;
                const payback              = savedByConsolidation > 0 ? d.newPlatformCost / (savedByConsolidation / 12) : 0;
                return `<div class="calc-grid">
                    <div class="panel">
                        <div class="panel-title">Current Software Landscape</div>
                        <div class="field"><label>Total SaaS licenses managed <span>${d.licenses}</span></label><input type="range" min="10" max="2000" step="10" data-key="licenses" value="${d.licenses}"></div>
                        <div class="field"><label>Avg license cost / user / mo <span>${fmt(d.avgLicenseCost)}</span></label><input type="range" min="10" max="500" data-key="avgLicenseCost" value="${d.avgLicenseCost}"></div>
                        <div class="field"><label>Redundant / overlapping apps <span>${d.redundantApps}</span></label><input type="range" min="0" max="50" data-key="redundantApps" value="${d.redundantApps}"></div>
                        <div class="field"><label>Unmanaged shadow IT apps <span>${d.shadowIT}</span></label><input type="range" min="0" max="100" data-key="shadowIT" value="${d.shadowIT}"></div>
                        <div class="field"><label>Avg cost per shadow IT app/yr <span>${fmt(d.shadowCostPer)}</span></label><input type="range" min="200" max="10000" step="100" data-key="shadowCostPer" value="${d.shadowCostPer}"></div>
                        <div class="field"><label>Consolidation savings potential <span>${d.consolidationPct}%</span></label><input type="range" min="10" max="70" data-key="consolidationPct" value="${d.consolidationPct}"></div>
                        <div class="field"><label>New consolidated platform cost <span>${fmtK(d.newPlatformCost)}</span></label><input type="range" min="5000" max="300000" step="5000" data-key="newPlatformCost" value="${d.newPlatformCost}"></div>
                    </div>
                    <div class="results-panel">
                        <div class="panel-title" style="color:rgba(255,255,255,0.45)">Consolidation Savings</div>
                        <div class="result-main">
                            <div class="result-label">Annual Net Savings</div>
                            <div class="result-value" style="color:${netSaving>=0?'#69F0AE':'#FF5252'}">${fmtK(netSaving)}</div>
                            <div class="result-sub">after new platform investment</div>
                        </div>
                        <div class="metrics-grid">
                            <div class="metric-card"><div class="metric-label">ROI</div><div class="metric-val ${roi>0?'positive':'negative'}">${pct(roi)}</div></div>
                            <div class="metric-card"><div class="metric-label">Payback</div><div class="metric-val positive">${payback<=0?'N/A':(payback<1?'< 1 mo':Math.round(payback)+' mos')}</div></div>
                            <div class="metric-card"><div class="metric-label">Current SaaS Spend</div><div class="metric-val warning">${fmtK(totalCurrentSpend)}</div></div>
                            <div class="metric-card"><div class="metric-label">Shadow IT Exposure</div><div class="metric-val warning">${fmtK(shadowITCost)}</div></div>
                        </div>
                        <div class="bar-row"><div class="bar-label-row"><span>License spend</span><span>${fmtK(annualLicenses)}</span></div><div class="bar-track"><div class="bar-fill" style="width:${getPct(annualLicenses,totalCurrentSpend)}%;background:#63D2FF"></div></div></div>
                        <div class="bar-row"><div class="bar-label-row"><span>Redundant app cost</span><span>${fmtK(redundantCost)}</span></div><div class="bar-track"><div class="bar-fill" style="width:${getPct(redundantCost,totalCurrentSpend)}%;background:#CE93D8"></div></div></div>
                        <div class="bar-row"><div class="bar-label-row"><span>Shadow IT</span><span>${fmtK(shadowITCost)}</span></div><div class="bar-track"><div class="bar-fill" style="width:${getPct(shadowITCost,totalCurrentSpend)}%;background:#FFD740"></div></div></div>
                        <div class="cta-box"><div class="cta-text">Ready to see these savings in your environment?</div><a href="<?php echo esc_url( get_option( 'it_roi_cta_url', '#contact' ) ); ?>" class="cta-btn" target="_blank" rel="noopener"><?php echo esc_html( get_option( 'it_roi_cta_text', 'Talk to an Advisor →' ) ); ?></a></div>
                    </div>
                </div>`;
            }

            function updateUI() {
                if      (currentTab === 'cloud')        container.innerHTML = renderCloud();
                else if (currentTab === 'security')     container.innerHTML = renderSecurity();
                else if (currentTab === 'productivity') container.innerHTML = renderProductivity();
                else if (currentTab === 'saas')         container.innerHTML = renderSaaS();
            }

            container.addEventListener('input', function(e) {
                if (e.target && e.target.type === 'range') {
                    const key = e.target.getAttribute('data-key');
                    if (key) { state[currentTab][key] = Number(e.target.value); updateUI(); }
                }
            });

            tabsInner.addEventListener('click', function(e) {
                const btn = e.target.closest('.tab-btn');
                if (!btn) return;
                tabsInner.querySelectorAll('.tab-btn').forEach(function(b) { b.classList.remove('active'); });
                btn.classList.add('active');
                currentTab = btn.getAttribute('data-tab');
                updateUI();
            });

            updateUI();
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initCrescoCalculator);
        } else {
            initCrescoCalculator();
        }
    })();
    </script>
    <?php
    return ob_get_clean();
}

add_shortcode( 'it_roi_calculator', 'render_it_roi_calculator' );

// Strip wpautop inside shortcode output (classic editor)
add_filter( 'the_content', 'shortcode_unautop', 100 );

// Strip wpautop for Elementor text editor widget
add_filter( 'elementor/widget/render_content', function( $content, $widget ) {
    if ( $widget->get_name() === 'text-editor' ) {
        $content = shortcode_unautop( $content );
        $content = do_shortcode( $content );
    }
    return $content;
}, 10, 2 );

/*
|--------------------------------------------------------------------------
| SETTINGS PAGE — customize company name, title, CTA
|--------------------------------------------------------------------------
*/

add_action( 'admin_menu', function () {
    add_options_page(
        'IT ROI Calculator Settings',
        'IT ROI Calculator',
        'manage_options',
        'it-roi-calculator',
        'it_roi_calculator_settings_page'
    );
});

add_action( 'admin_init', function () {
    register_setting( 'it_roi_calculator', 'it_roi_company_name', [ 'sanitize_callback' => 'sanitize_text_field' ] );
    register_setting( 'it_roi_calculator', 'it_roi_title',        [ 'sanitize_callback' => 'sanitize_text_field' ] );
    register_setting( 'it_roi_calculator', 'it_roi_subtitle',     [ 'sanitize_callback' => 'sanitize_text_field' ] );
    register_setting( 'it_roi_calculator', 'it_roi_cta_url',      [ 'sanitize_callback' => 'esc_url_raw' ] );
    register_setting( 'it_roi_calculator', 'it_roi_cta_text',     [ 'sanitize_callback' => 'sanitize_text_field' ] );
});

function it_roi_calculator_settings_page() { ?>
<div class="wrap">
    <h1>📊 IT ROI Calculator — Settings</h1>
    <p>Customize the branding and contact link shown inside the calculator. Use the shortcode <code>[it_roi_calculator]</code> on any page.</p>
    <form method="post" action="options.php">
        <?php settings_fields( 'it_roi_calculator' ); ?>
        <table class="form-table">
            <tr>
                <th>Company Name</th>
                <td>
                    <input type="text" name="it_roi_company_name" class="regular-text"
                           value="<?php echo esc_attr( get_option( 'it_roi_company_name', get_bloginfo('name') ) ); ?>">
                    <p class="description">Shown as the eyebrow label above the title (e.g. "Acme Corp")</p>
                </td>
            </tr>
            <tr>
                <th>Calculator Title</th>
                <td>
                    <input type="text" name="it_roi_title" class="regular-text"
                           value="<?php echo esc_attr( get_option( 'it_roi_title', 'IT ROI Calculators' ) ); ?>">
                </td>
            </tr>
            <tr>
                <th>Subtitle</th>
                <td>
                    <input type="text" name="it_roi_subtitle" class="regular-text"
                           value="<?php echo esc_attr( get_option( 'it_roi_subtitle', 'Estimate the value of your technology investments' ) ); ?>">
                </td>
            </tr>
            <tr>
                <th>CTA Button URL</th>
                <td>
                    <input type="url" name="it_roi_cta_url" class="regular-text"
                           value="<?php echo esc_attr( get_option( 'it_roi_cta_url', '#contact' ) ); ?>"
                           placeholder="https://yoursite.com/contact">
                    <p class="description">The "Talk to an Advisor" button link in each calculator tab</p>
                </td>
            </tr>
            <tr>
                <th>CTA Button Text</th>
                <td>
                    <input type="text" name="it_roi_cta_text" class="regular-text"
                           value="<?php echo esc_attr( get_option( 'it_roi_cta_text', 'Talk to an Advisor →' ) ); ?>">
                </td>
            </tr>
        </table>
        <?php submit_button( 'Save Settings' ); ?>
    </form>

    <hr>
    <h2>How to use</h2>
    <p>Add this shortcode to any page, post, or Elementor widget:</p>
    <code style="font-size:15px;padding:8px 12px;background:#f0f0f0;display:inline-block;border-radius:4px">[it_roi_calculator]</code>

    <h2 style="margin-top:24px">For developers — override via filter</h2>
    <pre style="background:#f0f0f0;padding:12px;border-radius:4px">// Override company name via code
add_filter( 'it_roi_calculator_company_name', function() {
    return 'Your Company Name';
});</pre>
</div>
<?php }
