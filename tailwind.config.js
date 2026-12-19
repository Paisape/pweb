/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    './*.{php,html}',
    './includes/**/*.{php,html}',
    './blog/**/*.{php,html}',
    './js/**/*.js',
    './about-us/**/*.{php,html}',
    './aeps/**/*.{php,html}',
    './bbps/**/*.{php,html}',
    './card-bin-lookup/**/*.{php,html}',
    './connected-banking/**/*.{php,html}',
    './contact/**/*.{php,html}',
    './excel-reconciliation-tool/**/*.{php,html}',
    './gst-invoice-generator/**/*.{php,html}',
    './hsn-sac-finder/**/*.{php,html}',
    './ifsc-finder/**/*.{php,html}',
    './mcc-finder/**/*.{php,html}',
    './neobanking/**/*.{php,html}',
    './onboarding-solution/**/*.{php,html}',
    './payment-gateway/**/*.{php,html}',
    './payment-orchestrator/**/*.{php,html}',
    './payout/**/*.{php,html}',
    './pos-solution/**/*.{php,html}',
    './privacy/**/*.{php,html}',
    './qr-code-solution/**/*.{php,html}',
    './reconciliation-solution/**/*.{php,html}',
    './refund-policy/**/*.{php,html}',
    './sms-solution/**/*.{php,html}',
    './soundbox/**/*.{php,html}',
    './switching-solution/**/*.{php,html}',
    './terms-and-conditions/**/*.{php,html}',
    './upi/**/*.{php,html}',
    './upi-qr-generator/**/*.{php,html}',
    './upi-switch/**/*.{php,html}',
    './waba-solution/**/*.{php,html}',
    './build.js'
  ],
  theme: {
    extend: {
      colors: {
        ink:     '#16233B',
        ink2:    '#22314D',
        body:    '#5C6B84',
        brand:   '#0E9BEE',
        brandDk: '#0B7FC4',
        brandLt: '#E6F3FD',
        mist:    '#F1F7FC',
        night:   '#302E45',
        night2:  '#26233A',
        deep:    '#111B2E',
        mint:    '#2ECFB4',
        mintLt:  '#E9F7F2'
      },
      fontFamily: {
        display: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
        sans:    ['Inter', 'system-ui', 'sans-serif'],
        mono:    ['"JetBrains Mono"', 'ui-monospace', 'monospace']
      },
      maxWidth: { site: '72rem' }
    }
  },
  plugins: []
};
