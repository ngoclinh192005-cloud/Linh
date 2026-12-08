

<?php

$ALL_STAFF = [
    'SYSTEM_ADMIN',
    'CHAIN_OWNER',
    'BRANCH_MANAGER',
    'WAREHOUSE_ACCOUNTANT',
    'CASHIER',
    'RECEPTIONIST',
    'SPA_STAFF'
];

$GLOBAL = [
    'SYSTEM_ADMIN',
    'CHAIN_OWNER'
];

$BRANCH_MANAGERS = [
    'SYSTEM_ADMIN',
    'CHAIN_OWNER',
    'BRANCH_MANAGER'
];

return [

    // 1. QUAN LY CHI NHANH
    'branches' => [

        'title' => 'Chi nhánh',
        'table' => 'branches',
        'roles' => $GLOBAL,
        'create' => true,
        'edit' => true,
        'delete' => true,

        'columns' => [
            'branch_code' => 'Mã chi nhánh',
            'branch_name' => 'Tên chi nhánh',
            'phone' => 'Điện thoại',
            'address' => 'Địa chỉ',
            'status' => 'Trạng thái'
        ],

        'fields' => [

            'branch_code' => [
                'label' => 'Mã chi nhánh',
                'type' => 'text',
                'required' => true
            ],

            'branch_name' => [
                'label' => 'Tên chi nhánh',
                'type' => 'text',
                'required' => true
            ],

            'phone' => [
                'label' => 'Số điện thoại',
                'type' => 'text'
            ],

            'email' => [
                'label' => 'Email',
                'type' => 'email'
            ],

            'address' => [
                'label' => 'Địa chỉ',
                'type' => 'textarea'
            ],

            'status' => [
                'label' => 'Trạng thái',
                'type' => 'select',
                'options' => [
                    'active' => 'Hoạt động',
                    'inactive' => 'Ngừng hoạt động'
                ],
                'required' => true
            ]

        ]
    ],

    // 2. TAI KHOAN VA NHAN VIEN
    'users' => [

        'title' => 'Tài khoản và nhân viên',
        'table' => 'users',
        'roles' => [
            'SYSTEM_ADMIN',
            'CHAIN_OWNER',
            'BRANCH_MANAGER'
        ],
        'create' => true,
        'edit' => true,
        'delete' => false,
        'scope' => 'branch',

        'columns' => [
            'username' => 'Tên đăng nhập',
            'full_name' => 'Họ tên',
            'role_id' => 'Vai trò',
            'branch_id' => 'Chi nhánh',
            'phone' => 'Điện thoại',
            'status' => 'Trạng thái'
        ],

        'relations' => [
            'role_id' => [
                'table' => 'roles',
                'value' => 'id',
                'label' => 'role_name'
            ],

            'branch_id' => [
                'table' => 'branches',
                'value' => 'id',
                'label' => 'branch_name'
            ]
        ],

        'fields' => [

            'full_name' => [
                'label' => 'Họ và tên',
                'type' => 'text',
                'required' => true
            ],

            'username' => [
                'label' => 'Tên đăng nhập',
                'type' => 'text',
                'required' => true
            ],

            'email' => [
                'label' => 'Email',
                'type' => 'email'
            ],

            'phone' => [
                'label' => 'Điện thoại',
                'type' => 'text'
            ],

            'role_id' => [
                'label' => 'Vai trò',
                'type' => 'relation',
                'relation' => 'role_id',
                'required' => true
            ],

            'branch_id' => [
                'label' => 'Chi nhánh',
                'type' => 'relation',
                'relation' => 'branch_id'
            ],

            'password' => [
                'label' => 'Mật khẩu (để trống nếu không đổi)',
                'type' => 'password',
                'only' => [
                    'SYSTEM_ADMIN',
                    'CHAIN_OWNER',
                    'BRANCH_MANAGER'
                ]
            ],

            'status' => [
                'label' => 'Trạng thái',
                'type' => 'select',
                'options' => [
                    'active' => 'Hoạt động',
                    'locked' => 'Đã khóa'
                ],
                'required' => true
            ]

        ]
    ],

    // 3. KHACH HANG
    'customers' => [

        'title' => 'Khách hàng',
        'table' => 'customers',
        'roles' => [
            'SYSTEM_ADMIN',
            'CHAIN_OWNER',
            'BRANCH_MANAGER',
            'CASHIER',
            'RECEPTIONIST'
        ],
        'create' => true,
        'edit' => true,
        'delete' => false,

        'columns' => [
            'full_name' => 'Họ tên',
            'phone' => 'Điện thoại',
            'email' => 'Email',
            'address' => 'Địa chỉ'
        ],

        'fields' => [

            'full_name' => [
                'label' => 'Họ và tên',
                'type' => 'text',
                'required' => true
            ],

            'phone' => [
                'label' => 'Điện thoại',
                'type' => 'text',
                'required' => true
            ],

            'email' => [
                'label' => 'Email',
                'type' => 'email'
            ],

            'address' => [
                'label' => 'Địa chỉ',
                'type' => 'textarea'
            ],

            'note' => [
                'label' => 'Ghi chú',
                'type' => 'textarea'
            ]

        ]
    ],

    // 4. HO SO THU CUNG
    'pets' => [

        'title' => 'Hồ sơ thú cưng',
        'table' => 'pets',
        'roles' => [
            'SYSTEM_ADMIN',
            'CHAIN_OWNER',
            'BRANCH_MANAGER',
            'CASHIER',
            'RECEPTIONIST',
            'SPA_STAFF',
            'CUSTOMER'
        ],
        'create' => true,
        'edit' => true,
        'delete' => false,
        'scope' => 'pets',

        'columns' => [
            'pet_name' => 'Tên thú cưng',
            'customer_id' => 'Khách hàng',
            'species' => 'Loài',
            'breed' => 'Giống',
            'gender' => 'Giới tính',
            'weight_kg' => 'Cân nặng'
        ],

        'relations' => [
            'customer_id' => [
                'table' => 'customers',
                'value' => 'id',
                'label' => 'full_name'
            ]
        ],

        'fields' => [

            'customer_id' => [
                'label' => 'Chủ nuôi',
                'type' => 'relation',
                'relation' => 'customer_id',
                'required' => true,
                'hide_for_customer' => true
            ],

            'pet_name' => [
                'label' => 'Tên thú cưng',
                'type' => 'text',
                'required' => true
            ],

            'species' => [
                'label' => 'Loài',
                'type' => 'select',
                'options' => [
                    'dog' => 'Chó',
                    'cat' => 'Mèo',
                    'other' => 'Khác'
                ],
                'required' => true
            ],

            'breed' => [
                'label' => 'Giống',
                'type' => 'text'
            ],

            'gender' => [
                'label' => 'Giới tính',
                'type' => 'select',
                'options' => [
                    'male' => 'Đực',
                    'female' => 'Cái',
                    'unknown' => 'Chưa rõ'
                ]
            ],

            'birth_date' => [
                'label' => 'Ngày sinh',
                'type' => 'date'
            ],

            'weight_kg' => [
                'label' => 'Cân nặng (kg)',
                'type' => 'number',
                'step' => '0.01'
            ],

            'color' => [
                'label' => 'Màu lông',
                'type' => 'text'
            ],

            'health_notes' => [
                'label' => 'Lưu ý sức khỏe',
                'type' => 'textarea'
            ]

        ]
    ],

    // 5. NHOM DICH VU SPA
    'service_categories' => [

        'title' => 'Nhóm dịch vụ',
        'table' => 'service_categories',
        'roles' => $BRANCH_MANAGERS,
        'create' => true,
        'edit' => true,
        'delete' => false,

        'columns' => [
            'category_name' => 'Tên nhóm',
            'description' => 'Mô tả',
            'status' => 'Trạng thái'
        ],

        'fields' => [

            'category_name' => [
                'label' => 'Tên nhóm dịch vụ',
                'type' => 'text',
                'required' => true
            ],

            'description' => [
                'label' => 'Mô tả',
                'type' => 'textarea'
            ],

            'status' => [
                'label' => 'Trạng thái',
                'type' => 'select',
                'options' => [
                    'active' => 'Hoạt động',
                    'inactive' => 'Ngừng hoạt động'
                ]
            ]

        ]
    ],

    // 6. DICH VU SPA
    'services' => [

        'title' => 'Dịch vụ Spa',
        'table' => 'services',
        'roles' => $BRANCH_MANAGERS,
        'create' => true,
        'edit' => true,
        'delete' => false,

        'columns' => [
            'service_code' => 'Mã dịch vụ',
            'service_name' => 'Tên dịch vụ',
            'category_id' => 'Nhóm',
            'duration_minutes' => 'Thời lượng (phút)',
            'base_price' => 'Giá',
            'status' => 'Trạng thái'
        ],

        'relations' => [
            'category_id' => [
                'table' => 'service_categories',
                'value' => 'id',
                'label' => 'category_name'
            ]
        ],

        'fields' => [

            'category_id' => [
                'label' => 'Nhóm dịch vụ',
                'type' => 'relation',
                'relation' => 'category_id'
            ],

            'service_code' => [
                'label' => 'Mã dịch vụ',
                'type' => 'text',
                'required' => true
            ],

            'service_name' => [
                'label' => 'Tên dịch vụ',
                'type' => 'text',
                'required' => true
            ],

            'description' => [
                'label' => 'Mô tả',
                'type' => 'textarea'
            ],

            'duration_minutes' => [
                'label' => 'Thời lượng (phút)',
                'type' => 'number',
                'required' => true,
                'step' => '1'
            ],

            'base_price' => [
                'label' => 'Giá dịch vụ',
                'type' => 'number',
                'required' => true,
                'step' => '1000'
            ],

            'status' => [
                'label' => 'Trạng thái',
                'type' => 'select',
                'options' => [
                    'active' => 'Hoạt động',
                    'inactive' => 'Ngừng hoạt động'
                ]
            ]

        ]
    ],

    // 7. LICH HEN SPA
    'appointments' => [

        'title' => 'Lịch hẹn Spa',
        'table' => 'appointments',
        'roles' => [
            'SYSTEM_ADMIN',
            'CHAIN_OWNER',
            'BRANCH_MANAGER',
            'RECEPTIONIST',
            'SPA_STAFF',
            'CUSTOMER'
        ],
        'create' => true,
        'edit' => true,
        'delete' => false,
        'scope' => 'appointments',

        'columns' => [
            'appointment_code' => 'Mã lịch',
            'branch_id' => 'Chi nhánh',
            'customer_id' => 'Khách hàng',
            'pet_id' => 'Thú cưng',
            'start_at' => 'Bắt đầu',
            'end_at' => 'Kết thúc',
            'status' => 'Trạng thái'
        ],

        'relations' => [

            'branch_id' => [
                'table' => 'branches',
                'value' => 'id',
                'label' => 'branch_name'
            ],

            'customer_id' => [
                'table' => 'customers',
                'value' => 'id',
                'label' => 'full_name'
            ],

            'pet_id' => [
                'table' => 'pets',
                'value' => 'id',
                'label' => 'pet_name'
            ],

            'assigned_staff_id' => [
                'table' => 'users',
                'value' => 'id',
                'label' => 'full_name',
                'where' => 'SPA_ONLY'
            ]

        ],

        'fields' => [

            'appointment_code' => [
                'label' => 'Mã lịch hẹn',
                'type' => 'text',
                'required' => true,
                'only' => [
                    'SYSTEM_ADMIN',
                    'CHAIN_OWNER',
                    'BRANCH_MANAGER',
                    'RECEPTIONIST'
                ]
            ],

            'branch_id' => [
                'label' => 'Chi nhánh',
                'type' => 'relation',
                'relation' => 'branch_id',
                'required' => true
            ],

            'customer_id' => [
                'label' => 'Khách hàng',
                'type' => 'relation',
                'relation' => 'customer_id',
                'required' => true,
                'hide_for_customer' => true
            ],

            'pet_id' => [
                'label' => 'Thú cưng',
                'type' => 'relation',
                'relation' => 'pet_id',
                'required' => true
            ],

            'assigned_staff_id' => [
                'label' => 'Nhân viên Spa',
                'type' => 'relation',
                'relation' => 'assigned_staff_id',
                'only' => [
                    'SYSTEM_ADMIN',
                    'CHAIN_OWNER',
                    'BRANCH_MANAGER',
                    'RECEPTIONIST'
                ]
            ],

            'start_at' => [
                'label' => 'Thời gian bắt đầu',
                'type' => 'datetime-local',
                'required' => true
            ],

            'end_at' => [
                'label' => 'Thời gian kết thúc',
                'type' => 'datetime-local',
                'required' => true
            ],

            'status' => [
                'label' => 'Trạng thái',
                'type' => 'select',
                'options' => [
                    'pending' => 'Chờ xác nhận',
                    'confirmed' => 'Đã xác nhận',
                    'rejected' => 'Từ chối',
                    'checked_in' => 'Đã tiếp nhận',
                    'in_progress' => 'Đang thực hiện',
                    'completed' => 'Hoàn thành',
                    'cancelled' => 'Đã hủy',
                    'no_show' => 'Không đến'
                ],
                'only' => [
                    'SYSTEM_ADMIN',
                    'CHAIN_OWNER',
                    'BRANCH_MANAGER',
                    'RECEPTIONIST',
                    'SPA_STAFF'
                ]
            ],

            'customer_note' => [
                'label' => 'Ghi chú của khách',
                'type' => 'textarea'
            ],

            'internal_note' => [
                'label' => 'Ghi chú nội bộ',
                'type' => 'textarea',
                'only' => [
                    'SYSTEM_ADMIN',
                    'CHAIN_OWNER',
                    'BRANCH_MANAGER',
                    'RECEPTIONIST'
                ]
            ]

        ]
    ],

    // 8. DICH VU TRONG LICH HEN
    'appointment_services' => [

        'title' => 'Dịch vụ trong lịch hẹn',
        'table' => 'appointment_services',
        'roles' => [
            'SYSTEM_ADMIN',
            'CHAIN_OWNER',
            'BRANCH_MANAGER',
            'RECEPTIONIST'
        ],
        'create' => true,
        'edit' => true,
        'delete' => true,
        'scope' => 'appointment_services',

        'columns' => [
            'appointment_id' => 'Lịch hẹn',
            'service_id' => 'Dịch vụ',
            'quantity' => 'Số lượng',
            'unit_price' => 'Đơn giá',
            'duration_minutes' => 'Thời lượng'
        ],

        'relations' => [
            'appointment_id' => [
                'table' => 'appointments',
                'value' => 'id',
                'label' => 'appointment_code'
            ],
            'service_id' => [
                'table' => 'services',
                'value' => 'id',
                'label' => 'service_name'
            ]
        ],

        'fields' => [
            'appointment_id' => [
                'label' => 'Lịch hẹn',
                'type' => 'relation',
                'relation' => 'appointment_id',
                'required' => true
            ],
            'service_id' => [
                'label' => 'Dịch vụ',
                'type' => 'relation',
                'relation' => 'service_id',
                'required' => true
            ],
            'quantity' => [
                'label' => 'Số lượng',
                'type' => 'number',
                'required' => true,
                'step' => '1'
            ],
            'unit_price' => [
                'label' => 'Đơn giá',
                'type' => 'number',
                'required' => true,
                'step' => '1000'
            ],
            'duration_minutes' => [
                'label' => 'Thời lượng (phút)',
                'type' => 'number',
                'required' => true,
                'step' => '1'
            ]
        ]
    ],

    // 9. HO SO CHAM SOC
    'service_records' => [

        'title' => 'Hồ sơ chăm sóc',
        'table' => 'service_records',
        'roles' => [
            'SYSTEM_ADMIN',
            'CHAIN_OWNER',
            'BRANCH_MANAGER',
            'RECEPTIONIST',
            'SPA_STAFF'
        ],
        'create' => true,
        'edit' => true,
        'delete' => false,
        'scope' => 'service_records',

        'columns' => [
            'appointment_id' => 'Lịch hẹn',
            'spa_staff_id' => 'Nhân viên Spa',
            'started_at' => 'Bắt đầu',
            'completed_at' => 'Hoàn thành'
        ],

        'relations' => [
            'appointment_id' => [
                'table' => 'appointments',
                'value' => 'id',
                'label' => 'appointment_code'
            ],
            'spa_staff_id' => [
                'table' => 'users',
                'value' => 'id',
                'label' => 'full_name'
            ]
        ],

        'fields' => [
            'appointment_id' => [
                'label' => 'Lịch hẹn',
                'type' => 'relation',
                'relation' => 'appointment_id',
                'required' => true
            ],
            'spa_staff_id' => [
                'label' => 'Nhân viên Spa',
                'type' => 'relation',
                'relation' => 'spa_staff_id'
            ],
            'pet_condition_before' => [
                'label' => 'Tình trạng trước chăm sóc',
                'type' => 'textarea'
            ],
            'care_content' => [
                'label' => 'Nội dung chăm sóc',
                'type' => 'textarea'
            ],
            'result_notes' => [
                'label' => 'Kết quả và lưu ý',
                'type' => 'textarea'
            ],
            'started_at' => [
                'label' => 'Thời gian bắt đầu',
                'type' => 'datetime-local'
            ],
            'completed_at' => [
                'label' => 'Thời gian hoàn thành',
                'type' => 'datetime-local'
            ]
        ]
    ],

    // 10. NHOM SAN PHAM
    'product_categories' => [

        'title' => 'Nhóm sản phẩm',
        'table' => 'product_categories',
        'roles' => $BRANCH_MANAGERS,
        'create' => true,
        'edit' => true,
        'delete' => false,

        'columns' => [
            'category_name' => 'Tên nhóm',
            'description' => 'Mô tả',
            'status' => 'Trạng thái'
        ],

        'fields' => [
            'category_name' => [
                'label' => 'Tên nhóm',
                'type' => 'text',
                'required' => true
            ],
            'description' => [
                'label' => 'Mô tả',
                'type' => 'textarea'
            ],
            'status' => [
                'label' => 'Trạng thái',
                'type' => 'select',
                'options' => [
                    'active' => 'Hoạt động',
                    'inactive' => 'Ngừng hoạt động'
                ]
            ]
        ]
    ],

    // 11. NHA CUNG CAP
    'suppliers' => [

        'title' => 'Nhà cung cấp',
        'table' => 'suppliers',
        'roles' => [
            'SYSTEM_ADMIN',
            'CHAIN_OWNER',
            'BRANCH_MANAGER',
            'WAREHOUSE_ACCOUNTANT'
        ],
        'create' => true,
        'edit' => true,
        'delete' => false,

        'columns' => [
            'supplier_code' => 'Mã NCC',
            'supplier_name' => 'Tên nhà cung cấp',
            'phone' => 'Điện thoại',
            'email' => 'Email',
            'status' => 'Trạng thái'
        ],

        'fields' => [
            'supplier_code' => [
                'label' => 'Mã nhà cung cấp',
                'type' => 'text',
                'required' => true
            ],
            'supplier_name' => [
                'label' => 'Tên nhà cung cấp',
                'type' => 'text',
                'required' => true
            ],
            'phone' => [
                'label' => 'Điện thoại',
                'type' => 'text'
            ],
            'email' => [
                'label' => 'Email',
                'type' => 'email'
            ],
            'address' => [
                'label' => 'Địa chỉ',
                'type' => 'textarea'
            ],
            'note' => [
                'label' => 'Ghi chú',
                'type' => 'textarea'
            ],
            'status' => [
                'label' => 'Trạng thái',
                'type' => 'select',
                'options' => [
                    'active' => 'Hoạt động',
                    'inactive' => 'Ngừng hoạt động'
                ]
            ]
        ]
    ],

    // 12. SAN PHAM
    'products' => [

        'title' => 'Sản phẩm',
        'table' => 'products',
        'roles' => [
            'SYSTEM_ADMIN',
            'CHAIN_OWNER',
            'BRANCH_MANAGER',
            'WAREHOUSE_ACCOUNTANT',
            'CASHIER'
        ],
        'create' => true,
        'edit' => true,
        'delete' => false,

        'columns' => [
            'product_code' => 'Mã SP',
            'product_name' => 'Tên sản phẩm',
            'category_id' => 'Nhóm',
            'sale_price' => 'Giá bán',
            'cost_price' => 'Giá nhập',
            'status' => 'Trạng thái'
        ],

        'relations' => [
            'category_id' => [
                'table' => 'product_categories',
                'value' => 'id',
                'label' => 'category_name'
            ],
            'supplier_id' => [
                'table' => 'suppliers',
                'value' => 'id',
                'label' => 'supplier_name'
            ]
        ],

        'fields' => [
            'category_id' => [
                'label' => 'Nhóm sản phẩm',
                'type' => 'relation',
                'relation' => 'category_id'
            ],
            'supplier_id' => [
                'label' => 'Nhà cung cấp',
                'type' => 'relation',
                'relation' => 'supplier_id'
            ],
            'product_code' => [
                'label' => 'Mã sản phẩm',
                'type' => 'text',
                'required' => true
            ],
            'product_name' => [
                'label' => 'Tên sản phẩm',
                'type' => 'text',
                'required' => true
            ],
            'unit_name' => [
                'label' => 'Đơn vị tính',
                'type' => 'text',
                'required' => true
            ],
            'description' => [
                'label' => 'Mô tả',
                'type' => 'textarea'
            ],
            'cost_price' => [
                'label' => 'Giá nhập',
                'type' => 'number',
                'step' => '1000',
                'required' => true
            ],
            'sale_price' => [
                'label' => 'Giá bán',
                'type' => 'number',
                'step' => '1000',
                'required' => true
            ],
            'status' => [
                'label' => 'Trạng thái',
                'type' => 'select',
                'options' => [
                    'active' => 'Hoạt động',
                    'inactive' => 'Ngừng kinh doanh'
                ]
            ]
        ]
    ],

    // 13. TON KHO
    'inventories' => [

        'title' => 'Tồn kho theo chi nhánh',
        'table' => 'inventories',
        'roles' => [
            'SYSTEM_ADMIN',
            'CHAIN_OWNER',
            'BRANCH_MANAGER',
            'WAREHOUSE_ACCOUNTANT'
        ],
        'create' => false,
        'edit' => false,
        'delete' => false,
        'scope' => 'branch',
        'readonly' => true,

        'columns' => [
            'branch_id' => 'Chi nhánh',
            'product_id' => 'Sản phẩm',
            'quantity' => 'Số lượng tồn',
            'updated_at' => 'Cập nhật lúc'
        ],

        'relations' => [
            'branch_id' => [
                'table' => 'branches',
                'value' => 'id',
                'label' => 'branch_name'
            ],
            'product_id' => [
                'table' => 'products',
                'value' => 'id',
                'label' => 'product_name'
            ]
        ],

        'fields' => []
    ],

    // 14. GIAO DICH KHO
    'inventory_transactions' => [

        'title' => 'Nhập / xuất / điều chỉnh kho',
        'table' => 'inventory_transactions',
        'roles' => [
            'SYSTEM_ADMIN',
            'CHAIN_OWNER',
            'BRANCH_MANAGER',
            'WAREHOUSE_ACCOUNTANT'
        ],
        'create' => true,
        'edit' => false,
        'delete' => false,
        'scope' => 'branch',

        'columns' => [
            'branch_id' => 'Chi nhánh',
            'product_id' => 'Sản phẩm',
            'transaction_type' => 'Loại giao dịch',
            'quantity' => 'Số lượng',
            'reference_code' => 'Mã chứng từ',
            'created_at' => 'Thời gian'
        ],

        'relations' => [
            'branch_id' => [
                'table' => 'branches',
                'value' => 'id',
                'label' => 'branch_name'
            ],
            'product_id' => [
                'table' => 'products',
                'value' => 'id',
                'label' => 'product_name'
            ]
        ],

        'fields' => [
            'branch_id' => [
                'label' => 'Chi nhánh',
                'type' => 'relation',
                'relation' => 'branch_id',
                'required' => true
            ],
            'product_id' => [
                'label' => 'Sản phẩm',
                'type' => 'relation',
                'relation' => 'product_id',
                'required' => true
            ],
            'transaction_type' => [
                'label' => 'Loại giao dịch',
                'type' => 'select',
                'options' => [
                    'IN' => 'Nhập kho',
                    'OUT' => 'Xuất kho',
                    'ADJUST' => 'Điều chỉnh tăng/giảm'
                ],
                'required' => true
            ],
            'quantity' => [
                'label' => 'Số lượng (nhập số dương)',
                'type' => 'number',
                'step' => '0.01',
                'required' => true
            ],
            'reference_code' => [
                'label' => 'Mã phiếu/chứng từ',
                'type' => 'text'
            ],
            'note' => [
                'label' => 'Ghi chú',
                'type' => 'textarea'
            ]
        ]
    ],

    // 15. DON HANG ONLINE
    'orders' => [

        'title' => 'Đơn hàng online',
        'table' => 'orders',
        'roles' => [
            'SYSTEM_ADMIN',
            'CHAIN_OWNER',
            'BRANCH_MANAGER',
            'CASHIER',
            'RECEPTIONIST',
            'CUSTOMER'
        ],
        'create' => true,
        'edit' => true,
        'delete' => false,
        'scope' => 'orders',

        'columns' => [
            'order_code' => 'Mã đơn',
            'customer_id' => 'Khách hàng',
            'branch_id' => 'Chi nhánh',
            'fulfillment_type' => 'Nhận hàng',
            'total_amount' => 'Tổng tiền',
            'status' => 'Trạng thái',
            'created_at' => 'Ngày tạo'
        ],

        'relations' => [
            'customer_id' => [
                'table' => 'customers',
                'value' => 'id',
                'label' => 'full_name'
            ],
            'branch_id' => [
                'table' => 'branches',
                'value' => 'id',
                'label' => 'branch_name'
            ]
        ],

        'fields' => [
            'order_code' => [
                'label' => 'Mã đơn hàng',
                'type' => 'text',
                'required' => true,
                'only' => [
                    'SYSTEM_ADMIN',
                    'CHAIN_OWNER',
                    'BRANCH_MANAGER',
                    'CASHIER',
                    'RECEPTIONIST'
                ]
            ],
            'customer_id' => [
                'label' => 'Khách hàng',
                'type' => 'relation',
                'relation' => 'customer_id',
                'required' => true,
                'hide_for_customer' => true
            ],
            'branch_id' => [
                'label' => 'Chi nhánh xử lý',
                'type' => 'relation',
                'relation' => 'branch_id',
                'required' => true
            ],
            'fulfillment_type' => [
                'label' => 'Hình thức nhận',
                'type' => 'select',
                'options' => [
                    'delivery' => 'Giao hàng',
                    'pickup' => 'Nhận tại cửa hàng'
                ],
                'required' => true
            ],
            'receiver_name' => [
                'label' => 'Tên người nhận',
                'type' => 'text'
            ],
            'receiver_phone' => [
                'label' => 'Điện thoại người nhận',
                'type' => 'text'
            ],
            'shipping_address' => [
                'label' => 'Địa chỉ giao hàng',
                'type' => 'textarea'
            ],
            'status' => [
                'label' => 'Trạng thái',
                'type' => 'select',
                'options' => [
                    'pending' => 'Chờ xác nhận',
                    'confirmed' => 'Đã xác nhận',
                    'preparing' => 'Đang chuẩn bị',
                    'ready_for_pickup' => 'Chờ nhận tại cửa hàng',
                    'shipping' => 'Đang giao',
                    'completed' => 'Hoàn thành',
                    'cancelled' => 'Đã hủy'
                ],
                'only' => [
                    'SYSTEM_ADMIN',
                    'CHAIN_OWNER',
                    'BRANCH_MANAGER',
                    'CASHIER',
                    'RECEPTIONIST'
                ]
            ],
            'customer_note' => [
                'label' => 'Ghi chú',
                'type' => 'textarea'
            ]
        ]
    ],

    // 16. CHI TIET DON HANG
    'order_items' => [

        'title' => 'Chi tiết đơn hàng',
        'table' => 'order_items',
        'roles' => [
            'SYSTEM_ADMIN',
            'CHAIN_OWNER',
            'BRANCH_MANAGER',
            'CASHIER',
            'RECEPTIONIST',
            'CUSTOMER'
        ],
        'create' => true,
        'edit' => false,
        'delete' => false,
        'scope' => 'order_items',

        'columns' => [
            'order_id' => 'Đơn hàng',
            'product_id' => 'Sản phẩm',
            'quantity' => 'Số lượng',
            'unit_price' => 'Đơn giá',
            'line_total' => 'Thành tiền'
        ],

        'relations' => [
            'order_id' => [
                'table' => 'orders',
                'value' => 'id',
                'label' => 'order_code'
            ],
            'product_id' => [
                'table' => 'products',
                'value' => 'id',
                'label' => 'product_name'
            ]
        ],

        'fields' => [
            'order_id' => [
                'label' => 'Đơn hàng',
                'type' => 'relation',
                'relation' => 'order_id',
                'required' => true
            ],
            'product_id' => [
                'label' => 'Sản phẩm',
                'type' => 'relation',
                'relation' => 'product_id',
                'required' => true
            ],
            'product_name_snapshot' => [
                'label' => 'Tên sản phẩm tại thời điểm đặt',
                'type' => 'text'
            ],
            'quantity' => [
                'label' => 'Số lượng',
                'type' => 'number',
                'required' => true,
                'step' => '0.01'
            ],
            'unit_price' => [
                'label' => 'Đơn giá',
                'type' => 'number',
                'required' => true,
                'step' => '1000'
            ],
            'line_total' => [
                'label' => 'Thành tiền (tự tính)',
                'type' => 'number',
                'step' => '1000'
            ]
        ]
    ],

    // 17. HOA DON
    'invoices' => [

        'title' => 'Hóa đơn',
        'table' => 'invoices',
        'roles' => [
            'SYSTEM_ADMIN',
            'CHAIN_OWNER',
            'BRANCH_MANAGER',
            'CASHIER',
            'CUSTOMER'
        ],
        'create' => true,
        'edit' => true,
        'delete' => false,
        'scope' => 'invoices',
        'readonly_roles' => ['CUSTOMER'],

        'columns' => [
            'invoice_code' => 'Mã hóa đơn',
            'branch_id' => 'Chi nhánh',
            'customer_id' => 'Khách hàng',
            'total_amount' => 'Tổng tiền',
            'status' => 'Trạng thái',
            'payment_status' => 'Thanh toán',
            'created_at' => 'Ngày tạo'
        ],

        'relations' => [
            'branch_id' => [
                'table' => 'branches',
                'value' => 'id',
                'label' => 'branch_name'
            ],
            'customer_id' => [
                'table' => 'customers',
                'value' => 'id',
                'label' => 'full_name'
            ]
        ],

        'fields' => [
            'invoice_code' => [
                'label' => 'Mã hóa đơn',
                'type' => 'text',
                'required' => true,
                'only' => [
                    'SYSTEM_ADMIN',
                    'CHAIN_OWNER',
                    'BRANCH_MANAGER',
                    'CASHIER'
                ]
            ],
            'branch_id' => [
                'label' => 'Chi nhánh',
                'type' => 'relation',
                'relation' => 'branch_id',
                'required' => true
            ],
            'customer_id' => [
                'label' => 'Khách hàng',
                'type' => 'relation',
                'relation' => 'customer_id',
                'hide_for_customer' => true
            ],
            'appointment_id' => [
                'label' => 'Mã lịch hẹn (nếu có)',
                'type' => 'number',
                'step' => '1'
            ],
            'order_id' => [
                'label' => 'Mã đơn hàng (nếu có)',
                'type' => 'number',
                'step' => '1'
            ],
            'subtotal' => [
                'label' => 'Tiền hàng/dịch vụ',
                'type' => 'number',
                'step' => '1000',
                'required' => true
            ],
            'discount_amount' => [
                'label' => 'Giảm giá',
                'type' => 'number',
                'step' => '1000'
            ],
            'total_amount' => [
                'label' => 'Tổng tiền',
                'type' => 'number',
                'step' => '1000',
                'required' => true
            ],
            'status' => [
                'label' => 'Trạng thái hóa đơn',
                'type' => 'select',
                'options' => [
                    'draft' => 'Nháp',
                    'issued' => 'Đã phát hành',
                    'cancelled' => 'Đã hủy'
                ],
                'only' => [
                    'SYSTEM_ADMIN',
                    'CHAIN_OWNER',
                    'BRANCH_MANAGER',
                    'CASHIER'
                ]
            ],
            'payment_status' => [
                'label' => 'Trạng thái thanh toán',
                'type' => 'select',
                'options' => [
                    'unpaid' => 'Chưa thanh toán',
                    'partial' => 'Thanh toán một phần',
                    'paid' => 'Đã thanh toán',
                    'refunded' => 'Đã hoàn tiền'
                ],
                'only' => [
                    'SYSTEM_ADMIN',
                    'CHAIN_OWNER',
                    'BRANCH_MANAGER',
                    'CASHIER'
                ]
            ]
        ]
    ],

    // 18. CHI TIET HOA DON
    'invoice_items' => [

        'title' => 'Chi tiết hóa đơn',
        'table' => 'invoice_items',
        'roles' => [
            'SYSTEM_ADMIN',
            'CHAIN_OWNER',
            'BRANCH_MANAGER',
            'CASHIER',
            'CUSTOMER'
        ],
        'create' => true,
        'edit' => true,
        'delete' => false,
        'scope' => 'invoice_items',

        'columns' => [
            'invoice_id' => 'Hóa đơn',
            'item_type' => 'Loại',
            'item_name_snapshot' => 'Tên hàng/dịch vụ',
            'quantity' => 'Số lượng',
            'unit_price' => 'Đơn giá',
            'line_total' => 'Thành tiền'
        ],

        'relations' => [
            'invoice_id' => [
                'table' => 'invoices',
                'value' => 'id',
                'label' => 'invoice_code'
            ]
        ],

        'fields' => [
            'invoice_id' => [
                'label' => 'Hóa đơn',
                'type' => 'relation',
                'relation' => 'invoice_id',
                'required' => true
            ],
            'item_type' => [
                'label' => 'Loại dòng',
                'type' => 'select',
                'options' => [
                    'service' => 'Dịch vụ',
                    'product' => 'Sản phẩm'
                ],
                'required' => true
            ],
            'service_id' => [
                'label' => 'ID dịch vụ (nếu là dịch vụ)',
                'type' => 'number',
                'step' => '1'
            ],
            'product_id' => [
                'label' => 'ID sản phẩm (nếu là sản phẩm)',
                'type' => 'number',
                'step' => '1'
            ],
            'item_name_snapshot' => [
                'label' => 'Tên hiển thị',
                'type' => 'text',
                'required' => true
            ],
            'quantity' => [
                'label' => 'Số lượng',
                'type' => 'number',
                'step' => '0.01',
                'required' => true
            ],
            'unit_price' => [
                'label' => 'Đơn giá',
                'type' => 'number',
                'step' => '1000',
                'required' => true
            ],
            'line_total' => [
                'label' => 'Thành tiền',
                'type' => 'number',
                'step' => '1000',
                'required' => true
            ]
        ]
    ],

    // 19. THANH TOAN
    'payments' => [

        'title' => 'Thanh toán',
        'table' => 'payments',
        'roles' => [
            'SYSTEM_ADMIN',
            'CHAIN_OWNER',
            'BRANCH_MANAGER',
            'CASHIER',
            'CUSTOMER'
        ],
        'create' => true,
        'edit' => false,
        'delete' => false,
        'scope' => 'payments',

        'columns' => [
            'invoice_id' => 'Hóa đơn',
            'payment_method' => 'Phương thức',
            'amount' => 'Số tiền',
            'payment_status' => 'Trạng thái',
            'paid_at' => 'Thời gian'
        ],

        'relations' => [
            'invoice_id' => [
                'table' => 'invoices',
                'value' => 'id',
                'label' => 'invoice_code'
            ]
        ],

        'fields' => [
            'invoice_id' => [
                'label' => 'Hóa đơn',
                'type' => 'relation',
                'relation' => 'invoice_id',
                'required' => true
            ],
            'payment_method' => [
                'label' => 'Phương thức',
                'type' => 'select',
                'options' => [
                    'cash' => 'Tiền mặt',
                    'bank_transfer' => 'Chuyển khoản',
                    'other' => 'Khác'
                ],
                'required' => true
            ],
            'amount' => [
                'label' => 'Số tiền',
                'type' => 'number',
                'step' => '1000',
                'required' => true
            ],
            'payment_status' => [
                'label' => 'Trạng thái',
                'type' => 'select',
                'options' => [
                    'paid' => 'Đã thanh toán',
                    'refunded' => 'Đã hoàn tiền'
                ]
            ],
            'note' => [
                'label' => 'Ghi chú',
                'type' => 'text'
            ]
        ]
    ],

    // 20. THU CHI
    'financial_transactions' => [

        'title' => 'Thu chi chi nhánh',
        'table' => 'financial_transactions',
        'roles' => [
            'SYSTEM_ADMIN',
            'CHAIN_OWNER',
            'BRANCH_MANAGER',
            'WAREHOUSE_ACCOUNTANT'
        ],
        'create' => true,
        'edit' => true,
        'delete' => false,
        'scope' => 'branch',

        'columns' => [
            'branch_id' => 'Chi nhánh',
            'transaction_type' => 'Loại',
            'category' => 'Danh mục',
            'description' => 'Diễn giải',
            'amount' => 'Số tiền',
            'transaction_date' => 'Ngày'
        ],

        'relations' => [
            'branch_id' => [
                'table' => 'branches',
                'value' => 'id',
                'label' => 'branch_name'
            ]
        ],

        'fields' => [
            'branch_id' => [
                'label' => 'Chi nhánh',
                'type' => 'relation',
                'relation' => 'branch_id',
                'required' => true
            ],
            'transaction_type' => [
                'label' => 'Loại giao dịch',
                'type' => 'select',
                'options' => [
                    'income' => 'Thu',
                    'expense' => 'Chi'
                ],
                'required' => true
            ],
            'category' => [
                'label' => 'Danh mục',
                'type' => 'text',
                'required' => true
            ],
            'description' => [
                'label' => 'Diễn giải',
                'type' => 'textarea'
            ],
            'amount' => [
                'label' => 'Số tiền',
                'type' => 'number',
                'step' => '1000',
                'required' => true
            ],
            'transaction_date' => [
                'label' => 'Ngày giao dịch',
                'type' => 'date',
                'required' => true
            ]
        ]
    ],

    // 21. NHAT KY HOAT DONG
    'activity_logs' => [

        'title' => 'Nhật ký hoạt động',
        'table' => 'activity_logs',
        'roles' => [
            'SYSTEM_ADMIN',
            'CHAIN_OWNER'
        ],
        'create' => false,
        'edit' => false,
        'delete' => false,
        'readonly' => true,

        'columns' => [
            'user_id' => 'ID người dùng',
            'action_name' => 'Hành động',
            'detail' => 'Chi tiết',
            'ip_address' => 'Địa chỉ IP',
            'created_at' => 'Thời gian'
        ],

        'fields' => []
    ]

];
