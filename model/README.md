File này dùng để giao việc lại khi có người cần giao 
T làm phần đăng nhập rồi cụ thể là: Tạo mới: AuthController.php Chỉnh sửa: route.php tụi m giúp t 

Phần Model — cần tạo file model/ModelUser.php với class ModelUser gồm các hàm:
findByUsernameOrEmail($identifier) → trả về 1 bản ghi users (kèm cột password để password_verify).
existsByUsernameOrEmail($username, $email, $excludeId = null) → trả về bool (khi $excludeId !== null thì loại trừ id != ? lúc cập nhật).
createUser($data) → INSERT INTO users (username, email, password, full_name, role, balance) ....
updateUser($id, $data) → UPDATE users ... WHERE id = ? (chỉ cập nhật password nếu $data['password'] tồn tại).
getAllCustomers() / findCustomerById($id) / deleteCustomer($id) → thao tác trên users với điều kiện role = 'member'.
getAllUsers() / searchUsers($keyword) / findUserById($id) / deleteUser($id) → thao tác trên toàn bộ bảng users.
Phần View — cần tạo trong thư mục view/auth/:
login.php (biến nhận: $error; form POST gửi username hoặc email, password).
register.php (biến nhận: $error, $formData; form POST gửi username, email, full_name, password, confirm_password).
customer_list.php (biến nhận: $customers; ô tìm kiếm GET id hoặc customer_id).
customer_form.php (biến nhận: $customer, $isEdit, $error; form POST gửi username, email, full_name, balance, password).
user_list.php (biến nhận: $users; ô tìm kiếm GET q).
user_form.php (biến nhận: $user, $roles, $isEdit, $error; form POST giống trên + select role).
