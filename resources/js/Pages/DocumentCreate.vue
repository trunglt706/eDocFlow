<script setup>
import { Head } from '@inertiajs/vue3';
import { onMounted, reactive, ref } from 'vue';
import axios from 'axios';

const props = defineProps({
    templateId: {
        type: Number,
        default: 1,
    },
    templateTitle: {
        type: String,
        default: 'Đơn xin xác nhận',
    },
});

const workspaceRef = ref(null);
const isSubmitting = ref(false);
const notification = ref('');

const fields = reactive({
    studentName: '',
    studentCode: '',
    className: '',
    requestReason: '',
    signature: '',
});

const editableFields = [
    {
        key: 'studentName',
        label: 'Họ và tên học viên',
        placeholder: 'Nhập họ và tên...',
    },
    {
        key: 'studentCode',
        label: 'Mã học viên',
        placeholder: 'Nhập mã học viên...',
    },
    {
        key: 'className',
        label: 'Lớp học',
        placeholder: 'Nhập lớp...',
    },
    {
        key: 'requestReason',
        label: 'Lý do',
        placeholder: 'Nhập lý do yêu cầu...',
    },
    {
        key: 'signature',
        label: 'Chữ ký',
        placeholder: 'Ký tên...',
    },
];

const sanitizeContent = (event) => {
    const element = event.target;
    const text = element.textContent?.trim() ?? '';
    if (text === '') {
        element.innerHTML = '';
    }
};

const onFieldInput = (field, event) => {
    const element = event.target;
    fields[field] = element.textContent?.trim() ?? '';
};

const submitDocument = async () => {
    if (!workspaceRef.value) {
        notification.value = 'Không thể tìm thấy nội dung tài liệu.';
        return;
    }

    const endpoint = typeof route === 'function' ? route('user.documents.store') : '/user/documents';
    const payload = {
        template_id: props.templateId,
        title: props.templateTitle,
        content_html: workspaceRef.value.innerHTML,
        department_id: null,
        status: 'PENDING',
    };

    isSubmitting.value = true;
    notification.value = '';

    try {
        await axios.post(endpoint, payload);
        notification.value = 'Tài liệu đã được gửi thành công.';
        Object.keys(fields).forEach((key) => {
            fields[key] = '';
        });
        workspaceRef.value.querySelectorAll('[contenteditable="true"]').forEach((node) => {
            node.textContent = '';
        });
    } catch (error) {
        notification.value = 'Có lỗi xảy ra khi gửi tài liệu. Vui lòng thử lại.';
    } finally {
        isSubmitting.value = false;
    }
};
</script>

<template>
    <Head title="Tạo tài liệu" />

    <div class="min-h-screen bg-zinc-600 py-10 px-4 sm:px-6 lg:px-8">
        <div class="relative max-w-7xl mx-auto">
            <div class="fixed right-6 top-24 z-30 flex flex-col gap-3 rounded-3xl bg-zinc-900/90 border border-zinc-700 p-4 shadow-2xl backdrop-blur-xl">
                <button type="button" class="group inline-flex items-center gap-2 rounded-full bg-white/5 px-4 py-3 text-sm font-semibold text-white transition hover:bg-white/10">
                    <span class="h-2.5 w-2.5 rounded-full bg-sky-400" />
                    Quay lại
                </button>
                <button type="button" class="group inline-flex items-center gap-2 rounded-full bg-white/5 px-4 py-3 text-sm font-semibold text-white transition hover:bg-white/10">
                    <span class="text-rose-300">🖨️</span>
                    Xem trước
                </button>
                <button type="button" class="group inline-flex items-center gap-2 rounded-full bg-white/5 px-4 py-3 text-sm font-semibold text-white transition hover:bg-white/10">
                    <span class="text-emerald-300">💾</span>
                    Lưu
                </button>
                <button type="button" class="group inline-flex items-center gap-2 rounded-full bg-white/5 px-4 py-3 text-sm font-semibold text-white transition hover:bg-white/10">
                    <span class="text-indigo-200">✉️</span>
                    Gửi email
                </button>
            </div>

            <div class="mx-auto max-w-3xl bg-white p-12 min-h-[1050px] shadow-2xl font-serif relative">
                <div ref="workspaceRef" class="relative" id="a4-workspace">
                    <div class="mb-8 text-center">
                        <p class="text-sm uppercase tracking-[0.35em] text-zinc-500">Cộng hòa Xã hội Chủ nghĩa Việt Nam</p>
                        <h1 class="mt-6 text-4xl font-semibold uppercase tracking-[0.2em] text-zinc-900">ĐƠN XIN XÁC NHẬN</h1>
                        <p class="mt-3 text-sm text-zinc-500">(Dành cho sinh viên)</p>
                    </div>

                    <section class="space-y-8 text-zinc-700 leading-7">
                        <p>
                            Kính gửi: <span class="text-zinc-900 font-semibold">Ban Giám hiệu</span>
                        </p>

                        <p>
                            Tôi tên là
                            <span class="inline-flex items-start relative editable-wrapper">
                                <span class="field-badge">Phần sinh viên nhập</span>
                                <span
                                    contenteditable="true"
                                    class="editable-field"
                                    role="textbox"
                                    aria-multiline="true"
                                    @input="onFieldInput('studentName', $event)"
                                    @blur="sanitizeContent($event)"
                                />
                            </span>
                            , mã sinh viên
                            <span class="inline-flex items-start relative editable-wrapper">
                                <span class="field-badge">Phần sinh viên nhập</span>
                                <span
                                    contenteditable="true"
                                    class="editable-field"
                                    role="textbox"
                                    aria-multiline="true"
                                    @input="onFieldInput('studentCode', $event)"
                                    @blur="sanitizeContent($event)"
                                />
                            </span>
                            , lớp
                            <span class="inline-flex items-start relative editable-wrapper">
                                <span class="field-badge">Phần sinh viên nhập</span>
                                <span
                                    contenteditable="true"
                                    class="editable-field"
                                    role="textbox"
                                    aria-multiline="true"
                                    @input="onFieldInput('className', $event)"
                                    @blur="sanitizeContent($event)"
                                />
                            </span>
                            .
                        </p>

                        <div class="space-y-2">
                            <h2 class="text-lg font-semibold text-zinc-900">Nội dung yêu cầu</h2>
                            <div class="editable-wrapper">
                                <span class="field-badge">Phần sinh viên nhập</span>
                                <div
                                    contenteditable="true"
                                    class="editable-field min-h-[120px]"
                                    role="textbox"
                                    aria-multiline="true"
                                    @input="onFieldInput('requestReason', $event)"
                                    @blur="sanitizeContent($event)"
                                />
                            </div>
                        </div>

                        <p>
                            Tôi kính đề nghị Nhà trường xem xét và xác nhận để phục vụ cho mục đích công tác/đăng ký học phần.
                        </p>

                        <div class="flex flex-col items-end">
                            <div class="editable-wrapper w-full max-w-md">
                                <span class="field-badge">Phần sinh viên nhập</span>
                                <div
                                    contenteditable="true"
                                    class="editable-field min-h-[56px]"
                                    role="textbox"
                                    aria-multiline="true"
                                    @input="onFieldInput('signature', $event)"
                                    @blur="sanitizeContent($event)"
                                />
                            </div>
                            <p class="mt-2 text-sm text-zinc-500">Ngày ... tháng ... năm ...</p>
                        </div>
                    </section>
                </div>

                <div class="mt-10 flex flex-col gap-4">
                    <button
                        type="button"
                        class="inline-flex justify-center items-center rounded-full bg-zinc-900 px-6 py-3 text-sm font-semibold text-white transition hover:bg-zinc-700 disabled:cursor-not-allowed disabled:bg-zinc-500"
                        :disabled="isSubmitting"
                        @click="submitDocument"
                    >
                        {{ isSubmitting ? 'Đang gửi...' : 'Gửi đơn' }}
                    </button>

                    <p v-if="notification" class="text-sm text-emerald-700">{{ notification }}</p>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
#a4-workspace {
    min-height: 1050px;
}

.editable-wrapper {
    position: relative;
    display: inline-flex;
    align-items: flex-start;
    border: 1px dashed #f87171;
    padding: 0.5rem 0.75rem;
    border-radius: 0.5rem;
    margin: 0 0.25rem;
    background-color: rgba(254, 226, 226, 0.2);
}

.field-badge {
    position: absolute;
    top: -0.75rem;
    right: -0.75rem;
    z-index: 10;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 0.25rem 0.5rem;
    border-radius: 9999px;
    background-color: #7f1d1d;
    color: white;
    font-size: 0.65rem;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    white-space: nowrap;
}

.editable-field {
    min-width: 8rem;
    min-height: 1.6rem;
    outline: none;
    white-space: pre-wrap;
    word-break: break-word;
    color: #111827;
}

.editable-field:empty:before {
    content: '.......';
    color: #9ca3af;
    pointer-events: none;
}

.editable-field[contenteditable='true'] {
    display: inline-block;
    width: auto;
    padding: 0.1rem 0.2rem;
}

.editable-wrapper .editable-field {
    width: 100%;
}
</style>
