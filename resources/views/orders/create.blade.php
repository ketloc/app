@extends('layouts.app')
@section('content')
<div class="container">
    <h4>Tạo đơn hàng mới</h4>
    <form action="{{ route('orders.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="customer_id" class="form-label">Khách hàng</label>
            <select name="customer_id" id="customer_id" class="form-control" required>
                <option value="">-- Chọn khách hàng --</option>
                @foreach($customers as $customer)
                    <option value="{{ $customer->id }}" {{ (isset($selectedCustomerId) && $customer->id == $selectedCustomerId) ? 'selected' : '' }}>{{ $customer->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="user_id" class="form-label">Nhân viên phụ trách</label>
            <select name="user_id" id="user_id" class="form-control" required>
                <option value="">-- Chọn nhân viên --</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3" hidden>
            <label for="status" class="form-label">Trạng thái</label>
            <select name="status" id="status" class="form-control">
                @foreach($statusOptions as $key => $label)
                    <option value="{{ $key }}" {{ old('status') == $key ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>

        {{-- Phần thêm sản phẩm vào đơn hàng --}}
        <div class="card mb-3">
            <div class="card-header">
                Chi tiết đơn hàng
            </div>
            <div class="card-body">
                {{-- Tìm kiếm và thêm sản phẩm --}}
                <div class="row g-2 mb-3">
                    <div class="col-md-5">
                        <label for="product_search" class="form-label">Tìm sản phẩm</label>
                        {{-- Input này sẽ được dùng bởi JS để tìm kiếm sản phẩm (ví dụ: Select2, Autocomplete) --}}
                        <select id="product_search" class="form-control"></select>
                    </div>
                </div>

                {{-- Bảng chi tiết sản phẩm --}}
                <table class="table table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 40%;">Sản phẩm</th>
                            <th style="width: 15%;">Số lượng</th>
                            <th style="width: 20%;">Đơn giá</th>
                            <th style="width: 20%;">Thành tiền</th>
                            <th style="width: 5%;"></th>
                        </tr>
                    </thead>
                    <tbody id="order-items-table">
                        {{-- Các dòng sản phẩm sẽ được thêm vào đây bằng JavaScript --}}
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" class="text-end"><strong>Tổng cộng:</strong></td>
                            <td colspan="2"><span id="order-total">0</span> đ</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
        {{-- Kết thúc phần thêm sản phẩm --}}

        <button type="submit" class="btn btn-primary">Tạo đơn hàng</button>
        <a href="{{ route('orders.index') }}" class="btn btn-secondary">Hủy</a>
    </form>
</div>

{{-- Thêm script để xử lý logic thêm/xóa sản phẩm --}}
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // TODO:
    // 1. Khởi tạo thư viện tìm kiếm sản phẩm (vd: Select2) cho #product_search
    // 2. Viết hàm xử lý khi chọn một sản phẩm:
    //    - Tạo một dòng mới (tr) trong tbody#order-items-table
    //    - Dòng mới chứa các input (tên, số lượng, giá) và input hidden cho product_id
    //    - Ví dụ: <input type="hidden" name="items[0][product_id]" value="123">
    //             <input type="number" name="items[0][quantity]" value="1" class="form-control item-quantity">
    // 3. Viết hàm tính toán lại tổng tiền #order-total mỗi khi số lượng hoặc danh sách sản phẩm thay đổi.
    // 4. Viết hàm xử lý khi bấm nút xóa một sản phẩm khỏi bảng.
});
</script>
@endpush
@endsection
