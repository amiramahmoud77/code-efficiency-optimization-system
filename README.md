# 🛠️ Code Efficiency Optimization System (Backend API)

This repository contains the core **Backend Engine** for the Code Optimization System. Built with **Laravel**, it acts as a robust API Gateway that manages authentication, project orchestration, and seamless integration with AI analysis services.

## 🏗️ System Architecture & Data Flow
Based on the implemented architecture (see diagram below), the backend manages the entire lifecycle of a code analysis request:

<p align="center">
  <img src="Gemini_Generated_Image_l16tvql16tvql16t.png" alt="System Architecture" width="850">
</p>

### The Workflow:
1.  **Authentication Layer:** Users authenticate via **Laravel Sanctum**. The system supports standard Register/Login alongside **Socialite integration** (Google, Apple, Facebook).
2.  **Request Handling:** Requests flow through **Custom Middlewares** for Auth Validation and Log Out handling (Token Revocation).
3.  **Core Logic (MVC):** The **Controller** processes the logic, while the **Model** interacts with the **MySQL Database** to manage Users, Projects, and Chat Logs.
4.  **Asynchronous Processing:** To ensure high performance, code submission is handled via **Laravel Queues**. This prevents the API from blocking while waiting for the AI engine.
5.  **AI Engine Integration:** The backend communicates with an external **FastAPI service** (AI Engine) to fetch optimization results and code analysis.

---

## 💻 Backend Tech Stack
* **Framework:** Laravel 10/11
* **Language:** PHP 8.x
* **Database:** MySQL (Relational Schema)
* **Authentication:** Laravel Sanctum & Socialite
* **Task Scheduling:** Laravel Queues & Workers
* **API Documentation:** Postman 

---

## 🔌 API Reference (Core Modules)

### 1. Authentication Module (`/api/auth`)
* `POST /register` & `/login`: Core user management.
* `GET /social-login/{provider}`: Handles OAuth with Google/Facebook/Apple.
* `POST /logout`: Secure token revocation.

### 2. Project & File Management (`/api/projects`)
* `POST /projects`: Create a new optimization workspace.
* `POST /files/upload`: Secure file handling for source code.
* `GET /projects/list`: Track history of analyzed projects.

### 3. Analysis & AI Chat System (`/api/analysis`)
* `POST /submit-code`: Send code to the queue for optimization.
* `GET /show-result`: Fetch the final optimized code and efficiency reports.
* `POST /chat/send`: Interactive AI Chat specialized in discussing the uploaded code/file.

---

## 🛠️ Key Backend Features Implemented
* **Decoupled Architecture:** Separation between the API logic and the AI processing engine.
* **Secure Auth Flow:** Complete Social Login integration and secure middleware guards.
* **Efficiency via Queues:** Background processing for heavy code analysis tasks.
* **Scalable ERD:** A database design optimized for tracking multiple versions of user projects and chat sessions.

---
