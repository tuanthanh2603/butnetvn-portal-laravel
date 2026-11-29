<script setup lang="ts">
import { Code2, Globe2, Layers3, Smartphone } from 'lucide-vue-next';
import ProductCategoryPage from '../../components/products/ProductCategoryPage.vue';

const products = [
    { name: 'BusNet CRM', description: 'Nền tảng quản lý khách hàng, công việc và cơ hội bán hàng tập trung cho đội ngũ.', platform: 'Web · Responsive', features: ['Quản lý khách hàng và pipeline', 'Phân quyền theo vai trò', 'Báo cáo và theo dõi tiến độ'], icon: Layers3, tone: 'from-cyan-600 to-blue-700' },
    { name: 'FieldMate', description: 'Ứng dụng web điều phối lịch làm việc, giao nhiệm vụ và cập nhật tiến độ tại hiện trường.', platform: 'Web · Mobile-ready', features: ['Lập lịch và phân công công việc', 'Cập nhật trạng thái theo thời gian thực', 'Tối ưu trải nghiệm trên thiết bị di động'], icon: Globe2, tone: 'from-indigo-600 to-violet-700' },
    { name: 'Client Portal', description: 'Cổng thông tin riêng giúp khách hàng theo dõi dự án, tài liệu và trao đổi với doanh nghiệp.', platform: 'Web · Portal', features: ['Không gian riêng cho từng khách hàng', 'Chia sẻ tài liệu an toàn', 'Lịch sử trao đổi rõ ràng'], icon: Code2, tone: 'from-teal-600 to-emerald-700' },
];
</script>

<template>
    <ProductCategoryPage eyebrow="Ứng dụng web" title="Nền tảng web linh hoạt cho doanh nghiệp"
        description="Xây dựng website và ứng dụng web có trải nghiệm rõ ràng, dễ mở rộng, phù hợp với cách doanh nghiệp của bạn đang vận hành."
        accent="cyan" :products="products" :hero-icon="Globe2" />
</template>
