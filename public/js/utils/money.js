(function (global) {
    'use strict';

    function toCentavos(amount) {
        if (amount === null || amount === undefined || amount === '') {
            return 0;
        }

        if (typeof amount === 'number') {
            return Number.isFinite(amount) ? Math.round((amount + Number.EPSILON) * 100) : 0;
        }

        const normalized = String(amount).replace(/[^0-9.-]/g, '').trim();
        if (!normalized || normalized === '-' || normalized === '.') {
            return 0;
        }

        const negative = normalized.startsWith('-');
        const unsigned = negative ? normalized.slice(1) : normalized;
        const [wholePart = '0', fracPart = ''] = unsigned.split('.');

        const whole = parseInt(wholePart || '0', 10);
        if (!Number.isFinite(whole)) {
            return 0;
        }

        const paddedFrac = (fracPart + '000').slice(0, 3);
        let cents = parseInt(paddedFrac.slice(0, 2), 10);
        if (parseInt(paddedFrac.charAt(2), 10) >= 5) {
            cents += 1;
        }

        const total = whole * 100 + cents;
        return negative ? -total : total;
    }

    function fromCentavos(centavos) {
        const value = Math.trunc(Number(centavos) || 0);
        return value / 100;
    }

    function addCentavos() {
        let sum = 0;
        for (let i = 0; i < arguments.length; i += 1) {
            sum += Math.round(Number(arguments[i]) || 0);
        }
        return sum;
    }

    function multiplyCentavos(centavos, quantity) {
        const unit = Math.round(Number(centavos) || 0);
        const qty = Number(quantity) || 0;
        return Math.round(unit * qty);
    }

    function formatPeso(centavos) {
        const value = Math.trunc(Number(centavos) || 0);
        const sign = value < 0 ? '-' : '';
        const absolutePesos = Math.abs(value) / 100;
        return sign + '\u20B1' + absolutePesos.toLocaleString('en-US', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2,
        });
    }

    global.IlaAnjuMoney = {
        toCentavos: toCentavos,
        fromCentavos: fromCentavos,
        addCentavos: addCentavos,
        multiplyCentavos: multiplyCentavos,
        formatPeso: formatPeso,
    };
})(window);
