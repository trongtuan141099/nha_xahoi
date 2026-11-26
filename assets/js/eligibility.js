'use strict';

function assessEligibility({ group, housing, support, proof, family, income }) {
    const reasons = [];
    const documents = ['Đơn đăng ký mua NOXH theo biểu mẫu của đợt tiếp nhận.',
        'Giấy tờ chứng minh thuộc nhóm đối tượng; đối chiếu mẫu áp dụng và thông tin định danh.'];
    let needsReview = false;
    let possibleBarrier = false;
    const specialGroup = ['forces', 'public', 'displaced', 'other'].includes(group);

    if (specialGroup) {
        needsReview = true;
        const notes = {
            forces: 'Lực lượng vũ trang áp dụng quy định riêng về thu nhập và xác nhận của đơn vị.',
            public: 'Cần đối chiếu quyết định và lý do trả lại nhà công vụ, cùng điều kiện nhà ở áp dụng cho trường hợp này.',
            displaced: 'Một số trường hợp thu hồi đất, nhà ở đủ điều kiện áp dụng cơ chế riêng về bốc thăm, nhà ở và thu nhập. Kiểm tra căn cứ thu hồi và phương án bồi thường.',
            other: 'Cần xác định nhóm được mua NOXH theo Luật Nhà ở và quy định áp dụng cho dự án.'
        };
        reasons.push(notes[group]);
        if (group === 'public') documents.push('Quyết định hoặc biên bản trả lại nhà ở công vụ theo mẫu áp dụng.');
        if (group === 'displaced') documents.push('Quyết định thu hồi và hồ sơ chứng minh việc bồi thường hoặc giải tỏa.');
    }
    if (group === 'merit') documents.push('Giấy tờ chứng minh người có công hoặc thân nhân liệt sĩ thuộc diện hỗ trợ.');
    if (group === 'urban-poor') documents.push('Giấy tờ chứng minh hộ nghèo hoặc cận nghèo tại đô thị theo mẫu áp dụng.');

    if (housing === 'large' || support === 'yes') {
        reasons.push('Thông tin nhà ở hoặc hỗ trợ đã nhận có thể ảnh hưởng điều kiện theo quy tắc chung. Đối chiếu với cơ quan có thẩm quyền.');
        possibleBarrier = !specialGroup;
    } else if (housing === 'unknown' || support === 'unknown') {
        reasons.push('Cần xác minh tình trạng sở hữu nhà ở và việc đã nhận hỗ trợ tại địa phương có dự án.');
        needsReview = true;
    } else {
        reasons.push('Câu trả lời về sở hữu nhà ở và hỗ trợ đã nhận phù hợp bước rà soát ban đầu theo quy tắc chung.');
    }
    documents.push(housing === 'small'
        ? 'Giấy tờ về sở hữu, diện tích và số người để xác định diện tích bình quân theo mẫu áp dụng.'
        : 'Giấy xác nhận điều kiện về nhà ở theo mẫu hoặc giấy tờ riêng nếu thuộc diện áp dụng cơ chế đặc thù.');

    if (group === 'income') {
        const thresholds = { single: 25000000, parent: 35000000, married: 50000000 };
        const limit = thresholds[family];
        if (!limit || income === null) {
            reasons.push('Thiếu thông tin để đối chiếu ngưỡng thu nhập thực nhận.');
            needsReview = true;
        } else {
            const label = new Intl.NumberFormat('vi-VN').format(limit);
            if (income <= limit) {
                reasons.push('Thu nhập đã nhập nằm trong ngưỡng tham chiếu ' + label + ' đồng/tháng cho trường hợp đã chọn.');
            } else {
                reasons.push('Thu nhập đã nhập cao hơn ngưỡng tham chiếu ' + label + ' đồng/tháng. Hãy kiểm tra hệ số địa phương và chính sách áp dụng cho hộ có người phụ thuộc.');
                needsReview = true;
            }
        }
        const sources = {
            employer: 'Giấy xác nhận đối tượng và thu nhập từ cơ quan, đơn vị hoặc doanh nghiệp theo mẫu.',
            pension: 'Giấy tờ về lương hưu và xác nhận theo thủ tục áp dụng cho người hưởng lương hưu do cơ quan BHXH chi trả.',
            residence: 'Giấy xác nhận thu nhập theo mẫu. Nếu thuộc nhóm khoản 5 Điều 76 và không có hợp đồng lao động, đối chiếu thủ tục xác nhận tại Công an cấp xã nơi thường trú, tạm trú hoặc nơi ở hiện tại.',
            unknown: 'Giấy xác nhận thu nhập theo mẫu; xác định cơ quan có thẩm quyền dựa trên nhóm đối tượng của bạn.'
        };
        documents.push(sources[proof]);
    }
    if (group === 'forces') documents.push('Giấy xác nhận của đơn vị theo mẫu dành cho lực lượng vũ trang.');
    reasons.push('Cư trú và BHXH được dùng để gợi ý giấy tờ, không phải tiêu chí loại trừ trong công cụ.');
    return {
        title: possibleBarrier ? 'Có điều kiện cần xác minh trước khi nộp'
            : needsReview ? 'Cần bổ sung thông tin hoặc đối chiếu quy định riêng'
                : 'Có thể tiếp tục chuẩn bị hồ sơ',
        reasons, documents
    };
}

if (typeof module !== 'undefined') {
    module.exports = { assessEligibility };
}

if (typeof document !== 'undefined') {
    const form = document.querySelector('#eligibility-form');
    const result = document.querySelector('#eligibility-result');
    const position = document.querySelector('#wizard-position');
    const progress = document.querySelector('#wizard-progress');
    const back = document.querySelector('#wizard-back');
    const next = document.querySelector('#wizard-next');
    const steps = [...form.querySelectorAll('[data-step]')];
    let current = 0;

    function showStep(focus) {
        steps.forEach((step, index) => {
            step.hidden = index !== current;
            step.disabled = index !== current;
        });
        position.textContent = 'Bước ' + (current + 1) + ' / ' + steps.length;
        progress.value = current + 1;
        back.hidden = current === 0;
        next.textContent = current === steps.length - 1 ? 'Xem kết quả' : 'Tiếp tục';
        if (focus) steps[current].querySelector('legend').focus();
    }

    function resultsList(selector, entries) {
        document.querySelector(selector).replaceChildren(...entries.map(entry => {
            const item = document.createElement('li');
            item.textContent = entry;
            return item;
        }));
    }

    form.addEventListener('submit', event => {
        event.preventDefault();
        if (current < steps.length - 1) {
            current++;
            showStep(true);
            return;
        }

        steps.forEach(step => { step.disabled = false; });
        const values = Object.fromEntries(new FormData(form));
        values.income = values.income === '' ? null : Number(values.income);
        const decision = assessEligibility(values);
        document.querySelector('#eligibility-verdict').textContent = decision.title;
        resultsList('#eligibility-reasons', decision.reasons);
        resultsList('#eligibility-documents', decision.documents);
        form.hidden = true;
        result.hidden = false;
        result.focus();
    });

    back.addEventListener('click', () => {
        current--;
        showStep(true);
    });
    document.querySelector('#wizard-reset').addEventListener('click', () => {
        form.reset();
        current = 0;
        form.hidden = false;
        result.hidden = true;
        showStep(true);
    });
    form.hidden = false;
    showStep(false);
}
