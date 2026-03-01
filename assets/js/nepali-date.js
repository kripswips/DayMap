const NepaliDate = (() => {

    /* ANCHOR: BS 2079/01/01 = AD 2022/04/14 */
    const ANCHOR = new Date(2022, 3, 14);   // month is 0-indexed in JS

    const MONTH_NAMES = [
        'Baisakh', 'Jestha',  'Ashadh',  'Shrawan',
        'Bhadra',  'Ashwin',  'Kartik',  'Mangsir',
        'Poush',   'Magh',    'Falgun',  'Chaitra',
    ];

    const BS_DATA = {
        2079: [31, 31, 32, 31, 31, 31, 30, 29, 30, 29, 30, 30],  // 365 days
        2080: [31, 32, 31, 32, 31, 30, 30, 30, 29, 29, 30, 30],  // 365 days
        2081: [31, 32, 31, 32, 31, 30, 30, 30, 29, 30, 29, 31],  // 366 days
        2082: [31, 31, 32, 31, 31, 31, 30, 29, 30, 29, 30, 30],  // 365 days
        2083: [31, 31, 32, 31, 31, 31, 30, 29, 30, 29, 30, 30],  // 365 days
        2084: [31, 32, 31, 32, 31, 30, 30, 30, 29, 29, 30, 31],  // 366 days
        2085: [30, 32, 31, 32, 31, 30, 30, 30, 29, 30, 29, 31],  // 365 days
        2086: [31, 31, 32, 31, 31, 31, 30, 29, 30, 29, 30, 30],  // 365 days
        2087: [31, 31, 32, 32, 31, 30, 30, 29, 30, 29, 30, 30],  // 365 days
        2088: [31, 32, 31, 32, 31, 30, 30, 30, 29, 29, 30, 31],  // 366 days
        2089: [30, 32, 31, 32, 31, 30, 30, 30, 29, 30, 29, 31],  // 365 days
    };

    const YEARS = Object.keys(BS_DATA).map(Number).sort((a, b) => a - b);

    /**
     * Convert an AD date → BS date object.
     * @param {Date|string} input  JS Date or 'YYYY-MM-DD' string
     * @returns {{ year, month, day, monthName } | null}
     */
    function adToBS(input) {
        let d;
        if (input instanceof Date) {
            d = new Date(input.getFullYear(), input.getMonth(), input.getDate());
        } else {
            const [y, m, dy] = String(input).slice(0, 10).split('-').map(Number);
            d = new Date(y, m - 1, dy);
        }

        let rem = Math.round((d - ANCHOR) / 86400000);
        if (rem < 0) return null;   // before anchor (pre-2022-04-14)

        for (const year of YEARS) {
            const months = BS_DATA[year];
            for (let mi = 0; mi < 12; mi++) {
                if (rem < months[mi]) {
                    return {
                        year,
                        month:     mi + 1,
                        day:       rem + 1,
                        monthName: MONTH_NAMES[mi],
                    };
                }
                rem -= months[mi];
            }
        }
        return null;   // beyond table
    }

    /**
     * Convert a BS date → AD Date object.
     * @param {number} bsYear
     * @param {number} bsMonth  1–12
     * @param {number} bsDay
     * @returns {Date|null}
     */
    function bsToAD(bsYear, bsMonth, bsDay) {
        if (!BS_DATA[bsYear]) return null;
        let total = 0;
        for (const y of YEARS) {
            if (y === bsYear) break;
            BS_DATA[y].forEach(m => { total += m; });
        }
        for (let m = 0; m < bsMonth - 1; m++) total += BS_DATA[bsYear][m];
        total += bsDay - 1;
        return new Date(ANCHOR.getTime() + total * 86400000);
    }

    /**
     * Format a BS object as a string.
     * @param {{ year, month, day, monthName? } | null} bs
     * @param {'numeric'|'long'} style
     * @returns {string}
     */
    function format(bs, style = 'numeric') {
        if (!bs) return '';
        if (style === 'long') return `${bs.day} ${bs.monthName || MONTH_NAMES[bs.month - 1]} ${bs.year} BS`;
        return `${bs.year}/${String(bs.month).padStart(2,'0')}/${String(bs.day).padStart(2,'0')}`;
    }

    /** Days in a given BS month. */
    function daysInMonth(bsYear, bsMonth) {
        return (BS_DATA[bsYear] || BS_DATA[2082])[bsMonth - 1];
    }

    /* ── Self-test (runs once on page load, logs to browser console) ──────── */
    (() => {
        const TESTS = [
            // [ AD string,     expYear, expMonth, expDay,  note ]
            ['2022-04-14',  2079,  1,  1, 'anchor: Baisakh 1 2079'],
            ['2023-01-01',  2079,  9, 17, 'Jan 1 2023 = Poush 17 2079'],
            ['2023-04-13',  2079, 12, 30, 'last day of BS 2079'],
            ['2023-04-14',  2080,  1,  1, 'Baisakh 1 2080'],
            ['2024-01-01',  2080,  9, 16, 'Jan 1 2024 = Poush 16 2080'],
            ['2024-04-13',  2081,  1,  1, 'Baisakh 1 2081'],
            ['2025-01-01',  2081,  9, 17, 'Jan 1 2025 = Poush 17 2081'],
            ['2025-04-14',  2082,  1,  1, 'Baisakh 1 2082'],
            ['2026-01-01',  2082,  9, 17, 'Jan 1 2026 = Poush 17 2082'],
            ['2026-04-14',  2083,  1,  1, 'Baisakh 1 2083'],
            ['2027-04-14',  2084,  1,  1, 'Baisakh 1 2084'],
            ['2028-04-14',  2085,  1,  1, 'Baisakh 1 2085'],
            ['2029-04-14',  2086,  1,  1, 'Baisakh 1 2086'],
            ['2030-04-14',  2087,  1,  1, 'Baisakh 1 2087'],
            ['2031-04-14',  2088,  1,  1, 'Baisakh 1 2088'],
            ['2032-04-14',  2089,  1,  1, 'Baisakh 1 2089'],
            ['2032-12-31',  2089,  9, 16, 'Dec 31 2032'],
        ];

        const failed = [];
        TESTS.forEach(([ad, ey, em, ed, note]) => {
            const r = adToBS(ad);
            if (!r || r.year !== ey || r.month !== em || r.day !== ed) {
                failed.push({ ad, ey, em, ed, note, got: r });
            }
        });

        if (failed.length === 0) {
            console.log('[NepaliDate] ✓ All tests passed. Coverage: 2022-04-14 → 2032-12-31');
        } else {
            console.error('[NepaliDate] FAILURES:');
            failed.forEach(({ ad, ey, em, ed, note, got }) =>
                console.error(`  FAIL [${note}]: ${ad} → expected BS ${ey}/${em}/${ed}, got:`, got)
            );
        }
    })();

    return { adToBS, bsToAD, format, daysInMonth, MONTH_NAMES };

})();
