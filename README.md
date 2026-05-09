# CRUD Category Laravel

## Deskripsi

Project ini merupakan lanjutan dari modul sebelumnya dengan menambahkan fitur CRUD Category pada Laravel.

Pada tugas ini dibuat:

- CRUD Category
- relasi antara Product dan Category
- tampilan total product pada setiap category
- perubahan form Add Product agar dapat memilih category
- gate akses untuk halaman Category
- tampilan role user pada halaman dashboard

---

## Fitur

- Menampilkan daftar category
- Menambah category
- Mengedit category
- Menghapus category
- Menampilkan total product pada setiap category
- Relasi category pada product
- Dropdown category pada form add product
- Gate akses category hanya untuk admin
- Role user tampil pada dashboard

---

## Alur Project

### 1. Menambahkan relasi category ke product

Kolom `category_id` ditambahkan ke tabel `products` agar setiap product dapat terhubung ke satu category.

### 2. Membuat CRUD Category

Fitur CRUD Category dibuat menggunakan:

- `CategoryController`
- `route resource`
- `view category`

### 3. Menampilkan total product

Pada halaman category digunakan relasi Laravel untuk menampilkan jumlah product pada setiap category.

### 4. Mengubah form Add Product

Form tambah product diubah agar user dapat memilih category melalui dropdown.

### 5. Menambahkan gate akses

Gate ditambahkan agar hanya admin yang dapat mengakses menu dan halaman category.

### 6. Menampilkan role di dashboard

Role user yang sedang login ditampilkan di halaman dashboard:

- Role: Admin
- Role: User

---

## Struktur File Utama

```bash
app/
├── Http/
│   ├── Controllers/
│   │   ├── CategoryController.php
│   │   └── ProductController.php
│   └── Requests/
│       ├── StoreProductRequest.php
│       └── UpdateProductRequest.php
├── Models/
│   ├── Category.php
│   └── Product.php
├── Providers/
│   └── AppServiceProvider.php

resources/
└── views/
    ├── category/
    │   ├── index.blade.php
    │   ├── create.blade.php
    │   └── edit.blade.php
    ├── product/
    │   ├── create.blade.php
    │   └── edit.blade.php
    ├── layouts/
    │   └── navigation.blade.php
    └── dashboard.blade.php

routes/
└── web.php
```


# Deskripsi
Dashboard admin <img width="1914" height="930" alt="image" src="https://github.com/user-attachments/assets/697522ac-2a5b-487e-980c-8df7dfa7ce50" />
Dashboard User
Halaman Category <img width="1914" height="713" alt="image" src="https://github.com/user-attachments/assets/58d0d8d5-8a11-4699-8a2f-f981a5a04101" />
Insert Category <img width="1440" height="653" alt="image" src="https://github.com/user-attachments/assets/3fefb414-32f0-48b1-a822-a8c2e1a749be" />
Berhasil menambahkan Category <img width="1919" height="822" alt="image" src="https://github.com/user-attachments/assets/807c5816-1737-4083-8649-5e2a84bd9612" />
Update Category <img width="1918" height="835" alt="image" src="https://github.com/user-attachments/assets/43aea5f1-79a6-4323-9ede-eaf50c44c943" />
Berhasil update category <img width="1915" height="844" alt="image" src="https://github.com/user-attachments/assets/fb3f1f42-8c9d-45dd-8323-f5c1365334f8" />
Hapus category <img width="1919" height="721" alt="image" src="https://github.com/user-attachments/assets/a7570be5-416c-4053-8abc-6668ea80d340" />
Insert Product <img width="1913" height="939" alt="image" src="https://github.com/user-attachments/assets/5e3349ce-3a55-4c19-bd0c-9ce6b8e6f4d9" />
Berhasil Insert <img width="1914" height="777" alt="image" src="https://github.com/user-attachments/assets/653d04c5-cf7a-44ce-a3fd-0d7751c2810c" />
Edit Product <img width="1914" height="943" alt="image" src="https://github.com/user-attachments/assets/a253f3bc-3a97-453f-a294-7cd02b9c8652" />
Berhasil edit product <img width="1788" height="593" alt="image" src="https://github.com/user-attachments/assets/6a3d2192-f4fc-41b5-a764-ff625aea00cf" />










