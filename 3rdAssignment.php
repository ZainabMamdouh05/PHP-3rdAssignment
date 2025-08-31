<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نظام إدارة بيانات الطلاب</title>
    <!-- تضمين Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- تضمين أيقونات Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #3498db;
            --secondary-color: #2c3e50;
            --accent-color: #e74c3c;
            --light-color: #ecf0f1;
            --dark-color: #2c3e50;
        }
        
        body {
            background-color: #f5f7fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding-bottom: 40px;
        }
        
        .header {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 25px 0;
            border-radius: 0 0 15px 15px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }
        
        .search-container {
            background-color: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            margin-bottom: 25px;
        }
        
        .table-container {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            margin-bottom: 25px;
        }
        
        .student-count {
            background-color: var(--light-color);
            color: var(--dark-color);
            padding: 15px;
            border-radius: 10px;
            text-align: center;
            font-weight: bold;
            font-size: 1.2rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }
        
        .table thead th {
            background-color: var(--secondary-color);
            color: white;
            font-weight: 600;
            padding: 15px;
        }
        
        .table tbody tr:hover {
            background-color: rgba(52, 152, 219, 0.1);
            transition: background-color 0.2s;
        }
        
        .action-buttons .btn {
            padding: 0.35rem 0.5rem;
            margin-left: 5px;
        }
        
        .highlight {
            background-color: #fff8e1 !important;
        }
        
        .modal-header {
            background-color: var(--secondary-color);
            color: white;
        }
        
        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }
        
        .btn-primary:hover {
            background-color: #2980b9;
            border-color: #2980b9;
        }
        
        .btn-danger {
            background-color: var(--accent-color);
            border-color: var(--accent-color);
        }
        
        @media (max-width: 768px) {
            .action-buttons {
                display: flex;
                flex-direction: column;
            }
            
            .action-buttons .btn {
                margin: 3px 0;
            }
        }
    </style>
</head>
<body>
    <!-- الرأس -->
    <div class="header">
        <div class="container">
            <h1 class="text-center"><i class="fas fa-user-graduate me-2"></i>نظام إدارة بيانات الطلاب</h1>
            <p class="text-center mb-0">قم بإدارة بيانات الطلاب بسهولة مع إمكانية البحث والتعديل</p>
        </div>
    </div>

    <div class="container">
        <!-- شريط البحث -->
        <div class="search-container">
            <div class="row align-items-center">
                <div class="col-md-6 mb-3 mb-md-0">
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-search"></i></span>
                        <input type="text" id="searchInput" class="form-control" placeholder="ابحث باسم الطالب...">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="d-flex justify-content-md-end">
                        <button class="btn btn-primary me-2" id="sortButton">
                            <i class="fas fa-sort-alpha-down me-1"></i>ترتيب الأسماء
                        </button>
                        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addStudentModal">
                            <i class="fas fa-plus-circle me-1"></i>إضافة طالب
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- جدول الطلاب -->
        <div class="table-container">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0">
                    <thead>
                        <tr>
                            <th>الرقم الجامعي</th>
                            <th>اسم الطالب</th>
                            <th>البريد الإلكتروني</th>
                            <th>المعدل التراكمي</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody id="studentsTableBody">
                        <!-- سيتم ملء هذا القسم بواسطة JavaScript -->
                    </tbody>
                </table>
            </div>
        </div>

        <!-- عدد الطلاب -->
        <div class="student-count">
            <i class="fas fa-users me-2"></i>
            <span id="studentsCount">0</span> عدد الطلاب الإجمالي
        </div>
    </div>

    <!-- نموذج تعديل بيانات الطالب -->
    <div class="modal fade" id="editStudentModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">تعديل بيانات الطالب</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="editStudentForm">
                        <input type="hidden" id="editIndex">
                        <div class="mb-3">
                            <label for="editStdNo" class="form-label">الرقم الجامعي</label>
                            <input type="text" class="form-control" id="editStdNo" required>
                        </div>
                        <div class="mb-3">
                            <label for="editStdName" class="form-label">اسم الطالب</label>
                            <input type="text" class="form-control" id="editStdName" required>
                        </div>
                        <div class="mb-3">
                            <label for="editStdEmail" class="form-label">البريد الإلكتروني</label>
                            <input type="email" class="form-control" id="editStdEmail" required>
                        </div>
                        <div class="mb-3">
                            <label for="editStdGAP" class="form-label">المعدل التراكمي</label>
                            <input type="number" step="0.1" min="0" max="100" class="form-control" id="editStdGAP" required>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="button" class="btn btn-primary" id="saveEditButton">حفظ التغييرات</button>
                </div>
            </div>
        </div>
    </div>

    <!-- نموذج إضافة طالب جديد -->
    <div class="modal fade" id="addStudentModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">إضافة طالب جديد</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="addStudentForm">
                        <div class="mb-3">
                            <label for="addStdNo" class="form-label">الرقم الجامعي</label>
                            <input type="text" class="form-control" id="addStdNo" required>
                        </div>
                        <div class="mb-3">
                            <label for="addStdName" class="form-label">اسم الطالب</label>
                            <input type="text" class="form-control" id="addStdName" required>
                        </div>
                        <div class="mb-3">
                            <label for="addStdEmail" class="form-label">البريد الإلكتروني</label>
                            <input type="email" class="form-control" id="addStdEmail" required>
                        </div>
                        <div class="mb-3">
                            <label for="addStdGAP" class="form-label">المعدل التراكمي</label>
                            <input type="number" step="0.1" min="0" max="100" class="form-control" id="addStdGAP" required>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="button" class="btn btn-primary" id="addStudentButton">إضافة الطالب</button>
                </div>
            </div>
        </div>
    </div>

    <!-- تضمين Bootstrap JS و Popper -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>

    <script>
        // بيانات الطلاب الأولية
        let students = [
            {
                stdNo: '20003',
                stdName: 'Ahmed Ali',
                stdEmail: 'ahmed@gmail.com',
                stdGAP: 88.7
            },
            {
                stdNo: '30304',
                stdName: 'Mona Khalid',
                stdEmail: 'mona@gmail.com',
                stdGAP: 78.5
            },
            {
                stdNo: '10002',
                stdName: 'Bilal Hmaza',
                stdEmail: 'bilal@gmail.com',
                stdGAP: 98.7
            },
            {
                stdNo: '10005',
                stdName: 'Said Ali',
                stdEmail: 'said@gmail.com',
                stdGAP: 98.7
            },
            {
                stdNo: '10007',
                stdName: 'Mohammed ahmed',
                stdEmail: 'mohamed@gmail.com',
                stdGAP: 98.7
            }
        ];

        // عناصر DOM
        const tableBody = document.getElementById('studentsTableBody');
        const studentsCount = document.getElementById('studentsCount');
        const searchInput = document.getElementById('searchInput');
        const sortButton = document.getElementById('sortButton');
        const saveEditButton = document.getElementById('saveEditButton');
        const addStudentButton = document.getElementById('addStudentButton');

        // عرض بيانات الطلاب في الجدول
        function renderStudentsTable(studentsArray = students) {
            tableBody.innerHTML = '';
            studentsCount.textContent = studentsArray.length;
            
            studentsArray.forEach((student, index) => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${student.stdNo}</td>
                    <td>${student.stdName}</td>
                    <td>${student.stdEmail}</td>
                    <td>${student.stdGAP}</td>
                    <td class="action-buttons">
                        <button class="btn btn-sm btn-primary edit-btn" data-index="${index}">
                            <i class="fas fa-edit"></i> تعديل
                        </button>
                        <button class="btn btn-sm btn-danger delete-btn" data-index="${index}">
                            <i class="fas fa-trash-alt"></i> حذف
                        </button>
                    </td>
                `;
                tableBody.appendChild(row);
            });
            
            // إضافة مستمعي الأحداث للأزرار
            document.querySelectorAll('.edit-btn').forEach(btn => {
                btn.addEventListener('click', (e) => {
                    const index = e.target.closest('.edit-btn').dataset.index;
                    openEditModal(index);
                });
            });
            
            document.querySelectorAll('.delete-btn').forEach(btn => {
                btn.addEventListener('click', (e) => {
                    const index = e.target.closest('.delete-btn').dataset.index;
                    deleteStudent(index);
                });
            });
        }

        // فتح نموذج التعديل
        function openEditModal(index) {
            const student = students[index];
            document.getElementById('editIndex').value = index;
            document.getElementById('editStdNo').value = student.stdNo;
            document.getElementById('editStdName').value = student.stdName;
            document.getElementById('editStdEmail').value = student.stdEmail;
            document.getElementById('editStdGAP').value = student.stdGAP;
            
            const modal = new bootstrap.Modal(document.getElementById('editStudentModal'));
            modal.show();
        }

        // حفظ التعديلات
        saveEditButton.addEventListener('click', () => {
            const index = document.getElementById('editIndex').value;
            students[index] = {
                stdNo: document.getElementById('editStdNo').value,
                stdName: document.getElementById('editStdName').value,
                stdEmail: document.getElementById('editStdEmail').value,
                stdGAP: parseFloat(document.getElementById('editStdGAP').value)
            };
            
            renderStudentsTable();
            const modal = bootstrap.Modal.getInstance(document.getElementById('editStudentModal'));
            modal.hide();
            
            // إظهار رسالة نجاح
            showAlert('تم تحديث بيانات الطالب بنجاح', 'success');
        });

        // إضافة طالب جديد
        addStudentButton.addEventListener('click', () => {
            const newStudent = {
                stdNo: document.getElementById('addStdNo').value,
                stdName: document.getElementById('addStdName').value,
                stdEmail: document.getElementById('addStdEmail').value,
                stdGAP: parseFloat(document.getElementById('addStdGAP').value)
            };
            
            students.push(newStudent);
            renderStudentsTable();
            const modal = bootstrap.Modal.getInstance(document.getElementById('addStudentModal'));
            modal.hide();
            
            // إعادة تعيين النموذج
            document.getElementById('addStudentForm').reset();
            
            // إظهار رسالة نجاح
            showAlert('تم إضافة الطالب الجديد بنجاح', 'success');
        });

        // حذف طالب
        function deleteStudent(index) {
            if (confirm('هل أنت متأكد من أنك تريد حذف هذا الطالب؟')) {
                students.splice(index, 1);
                renderStudentsTable();
                showAlert('تم حذف الطالب بنجاح', 'danger');
            }
        }

        // البحث عن الطلاب
        searchInput.addEventListener('input', () => {
            const searchTerm = searchInput.value.toLowerCase();
            if (searchTerm === '') {
                renderStudentsTable();
                return;
            }
            
            const filteredStudents = students.filter(student => 
                student.stdName.toLowerCase().includes(searchTerm) || 
                student.stdNo.includes(searchTerm)
            );
            
            renderStudentsTable(filteredStudents);
        });

        // ترتيب الطلاب أبجديًا
        let ascendingOrder = true;
        sortButton.addEventListener('click', () => {
            students.sort((a, b) => {
                const nameA = a.stdName.toLowerCase();
                const nameB = b.stdName.toLowerCase();
                
                if (ascendingOrder) {
                    return nameA.localeCompare(nameB);
                } else {
                    return nameB.localeCompare(nameA);
                }
            });
            
            ascendingOrder = !ascendingOrder;
            sortButton.innerHTML = ascendingOrder ? 
                '<i class="fas fa-sort-alpha-down me-1"></i>ترتيب الأسماء' : 
                '<i class="fas fa-sort-alpha-up me-1"></i>ترتيب الأسماء';
            
            renderStudentsTable();
        });

        // إظهار رسائل التنبيه
        function showAlert(message, type) {
            const alertDiv = document.createElement('div');
            alertDiv.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
            alertDiv.style.top = '20px';
            alertDiv.style.right = '20px';
            alertDiv.style.zIndex = '1050';
            alertDiv.style.minWidth = '300px';
            alertDiv.innerHTML = `
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;
            
            document.body.appendChild(alertDiv);
            
            // إزالة التنبيه تلقائيًا بعد 3 ثوان
            setTimeout(() => {
                if (alertDiv.parentNode) {
                    alertDiv.parentNode.removeChild(alertDiv);
                }
            }, 3000);
        }

        // تهيئة الصفحة عند التحميل
        document.addEventListener('DOMContentLoaded', () => {
            renderStudentsTable();
        });
    </script>
</body>
</html>