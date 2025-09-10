# 📚 Laravel Multi-Auth Blog System  

A **multi-authentication blog platform** built with **Laravel**, featuring three distinct user roles:  
👑 **Admin**, ✍️ **Creator**, and 📖 **Reader**.  

This project demonstrates **role-based authentication**, **middleware restrictions**, and a **blog management system** (posts & categories).  

---

## ✨ Features  

### 👑 Admin  
- Manage Users  
- Manage Posts (CRUD)  
- Manage Categories (CRUD)  

### ✍️ Creator  
- Create / Edit / Delete own posts  
- Personal dashboard  

### 📖 Reader  
- Register / Login  
- Browse posts  
- Read details  

---

## ⚡ Tech Stack  
- **Framework:** Laravel 10+  
- **Database:** MySQL  
- **Frontend:** Blade + Bootstrap  
- **Auth:** Laravel Guards & Middleware  

---

## 📊 Project Role Flow  

```mermaid
flowchart TD
    A[Visitor] -->|Register/Login| B[Reader]
    B -->|Writes Blog| C[Creator]
    C -->|Manage own posts| C
    A -->|Admin Login| D[Admin]
    D -->|Manage Users| D
    D -->|Manage Posts & Categories| D
