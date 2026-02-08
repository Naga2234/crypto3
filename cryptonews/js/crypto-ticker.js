(function () {
    'use strict';
    let interval;
    const UPDATE = 30000;

    function fmt(price) {
        return '$' + price.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    function fmtChange(change) {
        if (change === 0) return '0.00%';
        return (change > 0 ? '+' : '') + change.toFixed(2) + '%';
    }

    function updateValue(id, value) {
        const el = document.getElementById(id);
        if (el) el.textContent = value;
    }

    function updateChange(id, change) {
        const el = document.getElementById(id);
        if (!el) return;
        el.textContent = fmtChange(change);
        el.className = 'ticker-change';
        if (change > 0) el.classList.add('positive');
        else if (change < 0) el.classList.add('negative');
    }

    function load() {
        fetch('https://api.coingecko.com/api/v3/simple/price?ids=bitcoin,ethereum,tether&vs_currencies=usd&include_24hr_change=true')
            .then((response) => response.json())
            .then((data) => {
                if (data.bitcoin) {
                    updateValue('btc-price', fmt(data.bitcoin.usd));
                    updateChange('btc-change', data.bitcoin.usd_24h_change);
                }
                if (data.ethereum) {
                    updateValue('eth-price', fmt(data.ethereum.usd));
                    updateChange('eth-change', data.ethereum.usd_24h_change);
                }
                if (data.tether) {
                    updateValue('usdt-price', '$' + data.tether.usd.toFixed(4));
                    updateChange('usdt-change', data.tether.usd_24h_change);
                }
            })
            .catch((error) => console.error('[Ticker]', error));
    }

    function init() {
        load();
        interval = setInterval(load, UPDATE);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }

    document.addEventListener('visibilitychange', () => {
        if (!document.hidden) load();
    });

    window.addEventListener('beforeunload', () => {
        if (interval) clearInterval(interval);
    });
})();
