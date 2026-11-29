<script setup lang="ts">
import { BarChart3, Database, Monitor, PackageCheck } from 'lucide-vue-next';
import ProductCategoryPage from '../../components/products/ProductCategoryPage.vue';

const products = [
    { name: 'StockFlow', description: 'Phần mềm quản lý kho gọn nhẹ, giúp kiểm soát nhập xuất tồn và tình trạng hàng hóa.', platform: 'Windows · macOS', features: ['Theo dõi nhập, xuất, tồn', 'Tìm kiếm và lọc nhanh', 'Báo cáo theo thời gian'], icon: PackageCheck, tone: 'from-violet-600 to-indigo-800' },
    { name: 'OfficeFlow', description: 'Bộ công cụ desktop hỗ trợ quản lý hồ sơ, quy trình và dữ liệu nội bộ hiệu quả.', platform: 'Windows', features: ['Quản lý dữ liệu tập trung', 'Quy trình thao tác rõ ràng', 'Sao lưu và khôi phục thuận tiện'], icon: Monitor, tone: 'from-blue-600 to-slate-800' },
    { name: 'ReportDesk', description: 'Ứng dụng tổng hợp và trực quan hóa số liệu để đội ngũ ra quyết định nhanh hơn.', platform: 'Windows · Desktop', features: ['Dashboard theo nhóm dữ liệu', 'Xuất báo cáo theo mẫu', 'Phân tích chỉ số dễ hiểu'], icon: BarChart3, tone: 'from-sky-600 to-cyan-800' },
];
</script>

<template>
    <ProductCategoryPage eyebrow="Phần mềm desktop" title="Công cụ desktop ổn định cho công việc hằng ngày"
        description="Phần mềm theo yêu cầu cho doanh nghiệp cần tốc độ, dữ liệu tập trung và quy trình vận hành ổn định trên máy tính."
        accent="indigo" :products="products" :hero-icon="Monitor" />
</template>
