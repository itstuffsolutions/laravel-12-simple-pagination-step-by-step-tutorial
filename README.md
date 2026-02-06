# 📄 Laravel 12 Simple Pagination – Step by Step Guide

A short and practical example showing how to implement **simple pagination in Laravel 12** using `simplePaginate()` with Eloquent and Blade.

📘 Full Tutorial:  
https://itstuffsolutiotions.io/laravel-12-simple-pagination-step-by-step-tutorial/

---

## ✨ Features

- 🔢 Simple previous/next pagination
- ⚡ Lightweight and fast
- 🧩 Easy Blade integration
- 🧠 Beginner-friendly example

---

## ⚙️ Controller Example

```php
public function index()
{
    $users = User::orderBy('id', 'desc')->simplePaginate(10);
    return view('users.index', compact('users'));
}
