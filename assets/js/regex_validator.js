/**
 * =============================================================================
 * TẬP QUY ĐỊNH REGULAR EXPRESSIONS (REGEX) CHUẨN CHO FRONT-END
 * Hệ thống Tuyển sinh vào lớp 10
 * =============================================================================
 */

const REGEX_RULES = {
    // 1. Căn cước công dân (CCCD) / Mã định danh cá nhân: đúng 12 chữ số
    cccd: {
        pattern: /^[0-9]{12}$/,
        message: 'CCCD/Mã định danh phải bao gồm đúng 12 chữ số.'
    },

    // 2. Số điện thoại di động Việt Nam (10 số, đầu 03, 05, 07, 08, 09)
    phone: {
        pattern: /^(0[3|5|7|8|9])[0-9]{8}$/,
        message: 'Số điện thoại không hợp lệ (Phải gồm 10 chữ số, bắt đầu bằng 03, 05, 07, 08 hoặc 09).'
    },

    // 3. Địa chỉ Email theo tiêu chuẩn
    email: {
        pattern: /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/,
        message: 'Địa chỉ Email không đúng định dạng (Ví dụ: hocsinh@gmail.com).'
    },

    // 4. Số báo danh (SBD): Đúng 6 chữ số
    sbd: {
        pattern: /^[0-9]{6}$/,
        message: 'Số báo danh phải gồm đúng 6 chữ số (Ví dụ: 100101).'
    },

    // 5. Điểm bài thi (Toán, Văn, Ngoại ngữ): Thang điểm 10 từ 0.00 đến 10.00
    score: {
        pattern: /^([0-9](\.[0-9]{1,2})?|10(\.0{1,2})?)$/,
        message: 'Điểm bài thi phải từ 0.00 đến 10.00 (tối đa 2 chữ số thập phân).'
    },

    // 6. Điểm ưu tiên: Từ 0.00 đến 5.00
    priority_score: {
        pattern: /^([0-4](\.[0-9]{1,2})?|5(\.0{1,2})?)$/,
        message: 'Điểm ưu tiên phải nằm trong khoảng từ 0.00 đến 5.00.'
    },

    // 7. Điểm trung bình lớp 9: Từ 0.00 đến 10.00
    gpa: {
        pattern: /^([0-9](\.[0-9]{1,2})?|10(\.0{1,2})?)$/,
        message: 'Điểm trung bình phải từ 0.00 đến 10.00.'
    },

    // 8. Mã thí sinh: Định dạng TS-xxx (ít nhất 3 chữ số sau gạch ngang)
    student_id: {
        pattern: /^TS-[0-9]{3,}$/,
        message: 'Mã thí sinh phải có dạng TS-xxx (Ví dụ: TS-001, TS-102).'
    },

    // 9. Mã trường học / Đơn vị: SO-xxx, THPT-xxx, THCS-xxx
    school_id: {
        pattern: /^(THPT|THCS|SO)-[A-Za-z0-9_-]+$/,
        message: 'Mã đơn vị phải bắt đầu bằng THPT-, THCS- hoặc SO- (Ví dụ: THPT-01).'
    },

    // 10. Mã cán bộ: Định dạng CB-xx
    officer_id: {
        pattern: /^CB-[0-9]{2,}$/,
        message: 'Mã cán bộ phải có dạng CB-xx (Ví dụ: CB-01).'
    },

    // 11. Mã phách bài thi: Từ 3 đến 20 ký tự chữ, số hoặc gạch ngang
    phach: {
        pattern: /^[A-Za-z0-9_-]{3,20}$/,
        message: 'Mã phách phải từ 3 đến 20 ký tự chữ, số hoặc gạch nối (Ví dụ: PH-T-8801).'
    },

    // 12. Tên đăng nhập: 3 đến 30 ký tự (chữ, số hoặc gạch dưới)
    username: {
        pattern: /^[a-zA-Z0-9_]{3,30}$/,
        message: 'Tên đăng nhập từ 3 - 30 ký tự, chỉ gồm chữ, số hoặc dấu gạch dưới.'
    },

    // 13. Mật khẩu: Tối thiểu 3 ký tự
    password: {
        pattern: /^.{3,50}$/,
        message: 'Mật khẩu phải có độ dài từ 3 đến 50 ký tự.'
    },

    // 14. Lớp học: Bắt đầu bằng 9 (Ví dụ 9A1, 9B, 9A12)
    class_name: {
        pattern: /^9[A-Za-z0-9]{1,4}$/,
        message: 'Tên lớp học phải bắt đầu bằng số 9 (Ví dụ: 9A1, 9B2).'
    },

    // 15. Năm học / Năm tuyển sinh: Đúng 4 chữ số
    year: {
        pattern: /^(19|20)\d{2}$/,
        message: 'Năm học phải gồm 4 chữ số (Ví dụ: 2026).'
    },

    // 16. Họ và tên: Tiếng Việt có dấu, 2 đến 50 ký tự, không chứa số hay ký tự lạ
    fullname: {
        pattern: /^[a-zA-ZÀÁÂÃÈÉÊÌÍÒÓÔÕÙÚĂĐĨŨƠàáâãèéêìíòóôõùúăđĩũơƯĂẠẢẤẦẨẪẬẮẰẲẴẶẸẺẼỀỀỂưăạảấầẩẫậắằẳẵặẹẻẽềềểỄỆỈỊỌỎỐỒỔỖỘỚỜỞỠỢỤỦỨỪễệỉịọỏốồổỗộớờởỡợụủứừỬỮỰỲỴÝỶỸửữựỳỵỷỹ\s]{2,50}$/,
        message: 'Họ và tên phải là chữ cái Tiếng Việt hợp lệ từ 2 đến 50 ký tự.'
    }
};

/**
 * Hàm kiểm tra regex cho một trường nhập liệu cụ thể
 * @param {string} ruleName Tên quy tắc trong REGEX_RULES
 * @param {string} value Giá trị cần kiểm tra
 * @returns {Object} { isValid: boolean, message: string }
 */
function testRegex(ruleName, value) {
    const rule = REGEX_RULES[ruleName];
    if (!rule) {
        return { isValid: true, message: '' };
    }
    const val = (value || '').trim();
    if (val === '') {
        return { isValid: false, message: 'Trường này không được để trống.' };
    }
    const isValid = rule.pattern.test(val);
    return {
        isValid: isValid,
        message: isValid ? '' : rule.message
    };
}

// Xuất ra phạm vi window để toàn bộ các view HTML có thể gọi trực tiếp
window.REGEX_RULES = REGEX_RULES;
window.testRegex = testRegex;
