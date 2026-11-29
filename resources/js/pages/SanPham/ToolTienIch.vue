<script setup lang="ts">
import { Code2, FileCog, Sparkles, Wrench } from 'lucide-vue-next';
import ProductCategoryPage from '../../components/products/ProductCategoryPage.vue';

const products = [
    { name: 'QuickDesk', description: 'Tự động hóa các thao tác lặp lại để đội ngũ tiết kiệm thời gian mỗi ngày.', platform: 'Windows · Utility', features: ['Thao tác nhanh bằng phím tắt', 'Cấu hình theo quy trình riêng', 'Nhẹ, dễ cài đặt và sử dụng'], icon: Sparkles, tone: 'from-orange-500 to-amber-700' },
    { name: 'DataBridge', description: 'Công cụ hỗ trợ chuẩn hóa, chuyển đổi và đồng bộ dữ liệu giữa các hệ thống.', platform: 'Desktop · Utility', features: ['Kiểm tra dữ liệu trước khi chuyển', 'Hỗ trợ nhiều định dạng', 'Nhật ký xử lý dễ tra cứu'], icon: Code2, tone: 'from-teal-600 to-cyan-800' },
    { name: 'FormKit', description: 'Bộ tiện ích tạo biểu mẫu, tài liệu và quy trình nội bộ nhanh chóng.', platform: 'Web · Utility', features: ['Mẫu biểu có thể tái sử dụng', 'Tùy biến trường dữ liệu', 'Xuất tài liệu theo nhu cầu'], icon: FileCog, tone: 'from-rose-600 to-fuchsia-800' },
];
</script>

<template>
    <ProductCategoryPage eyebrow="Tool tiện ích" title="Tiện ích nhỏ, hiệu quả lớn" description="Những công cụ được thiết kế để giải quyết nhanh các tác vụ cụ thể, giúp công việc của bạn nhẹ nhàng và nhất quán hơn." accent="orange" :products="products" :hero-icon="Wrench" />
</template>
