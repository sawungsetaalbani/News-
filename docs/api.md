http://localhost:8000/api/

GET /category
{
    "status": true,
    "message": "Berhasil",
    "data": [
        {
            "id": 1,
            "nama": "Olahraga",
            "slug": "olahraga"
        }
    ]
}

GET /category/{id}
{
    "status": true,
    "message": "Berhasil",
    "data": {
        "id": 1,
        "nama": "Olahraga",
        "slug": "olahraga"
    }
}

POST /category
{
    "status": true,
    "message": "Kategori berhasil ditambahkan",
    "data": {
        "id": 2,
        "nama": "Pendidikan",
        "slug": "pendidikan"
    }
}

PUT /category/{id}
{
    "status": true,
    "message": "Kategori berhasil diupdate",
    "data": {
        "id": 2,
        "nama": "Teknologi",
        "slug": "teknologi"
    }
}

DELETE /category/{id}
{
    "status": true,
    "message": "Kategori berhasil dihapus"
}

GET /news
{
    "status": true,
    "message": "Berhasil",
    "data": [
        {
            "id": 1,
            "title": "AI Indonesia Maju",
            "content": "Isi berita...",
            "image": "posts/ai.jpg",
            "category_id": 1,
            "created_at": "2026-04-13"
        }
    ]
}

GET /news/{id}
{
    "status": true,
    "message": "Berhasil",
    "data": {
        "id": 1,
        "title": "AI Indonesia Maju",
        "content": "Isi berita...",
        "image": "posts/ai.jpg",
        "category_id": 1
    }
}

POST /news
{
    "title": "Teknologi Baru",
    "content": "Isi berita...",
    "category_id": 1
}

{
    "status": true,
    "message": "Berhasil",
    "data": {
        "id": 2,
        "title": "Teknologi Baru",
        "content": "Isi berita...",
        "image": "posts/file.jpg",
        "category_id": 1
    }
}

PUT /news/{id}
{
    "title": "Update Judul",
    "content": "Update isi",
    "category_id": 1
}

{
    "status": true,
    "message": "Berhasil",
    "data": {
        "id": 2,
        "title": "Update Judul",
        "content": "Update isi",
        "category_id": 1
    }
}

DELETE /news/{id}
{
    "status": true,
    "message": "Berhasil menghapus data"
}

GET /news/category/{id}
{
    "status": true,
    "message": "Berhasil",
    "data": [
        {
            "id": 1,
            "title": "AI Indonesia Maju",
            "category_id": 1
        }
    ]
}