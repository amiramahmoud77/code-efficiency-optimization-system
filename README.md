
<div align="center">

<img src="https://readme-typing-svg.demolab.com?font=Fira+Code&size=32&duration=3000&pause=1000&color=6366F1&center=true&vCenter=true&width=600&lines=Code+Efficiency+Optimization;System+%F0%9F%9A%80;AI-Powered+Code+Analysis;Web+Application+%26+Mobile+App" alt="Typing SVG" />

<br/>

<img src="https://img.shields.io/badge/Laravel-12.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white"/>
<img src="https://img.shields.io/badge/PHP-8.2-777BB4?style=for-the-badge&logo=php&logoColor=white"/>
<img src="https://img.shields.io/badge/FastAPI-Python-009688?style=for-the-badge&logo=fastapi&logoColor=white"/>
<img src="https://img.shields.io/badge/Flutter-Mobile-02569B?style=for-the-badge&logo=flutter&logoColor=white"/>
<img src="https://img.shields.io/badge/React-Web-61DAFB?style=for-the-badge&logo=react&logoColor=white"/>
<img src="https://img.shields.io/badge/MySQL-Database-4479A1?style=for-the-badge&logo=mysql&logoColor=white"/>
<img src="https://img.shields.io/badge/Sanctum-Auth-FF2D20?style=for-the-badge&logo=laravel&logoColor=white"/>

<br/><br/>

> **🎓 Graduation Project — Faculty of Computer Science**  
> An intelligent system that analyzes source code, detects inefficiencies, and suggests AI-powered optimizations across multiple programming languages.

---

</div>

## 📸 System Architecture

<div align="center">

<img src="assets/architecture.png" width="90%" alt="CEOS System Architecture"/>

> *Full system flow: from user authentication through AI analysis to optimized code output*
</div>
---

## 🌟 What is CEOS?

**Code Efficiency Optimization System (CEOS)** is a full-stack intelligent platform that helps developers write **better, faster, and cleaner code**.

Simply upload or paste your code → our AI engine analyzes it → you get:
- ✅ Detected issues & bugs
- ✅ Efficiency score (0–100)
- ✅ Optimized version of your code
- ✅ Detailed suggestions with explanations
- ✅ Chat interface to discuss your code with AI

---

## ✨ Key Features

<table>
<tr>
<td width="50%">

### 🔐 Smart Authentication
- Email & Password Registration/Login
- Social Login (Google, Facebook, Apple)
- Token-based Auth with Laravel Sanctum
- Secure Logout with Token Revocation

</td>
<td width="50%">

### 📁 Project Management
- Create & organize coding projects
- Upload source files (any language)
- List, view, update & delete projects
- File management per project

</td>
</tr>
<tr>
<td width="50%">

### 🤖 AI Code Analysis
- Submit code snippets or full files
- Real-time analysis via FastAPI engine
- Get efficiency score & optimized code
- Detect issues with fix suggestions

</td>
<td width="50%">

### 💬 Intelligent Chat System
- Conversation-based AI chat
- Send code/files directly in chat
- Context-aware responses
- Full chat history management

</td>
</tr>
</table>

---

## 🏗️ System Architecture

```

┌─────────────────────────────────────────────────────────────┐
│                        CLIENT LAYER                         │
│         Flutter (Mobile)  ◄──►  React JS (Web)             │
└──────────────────────┬──────────────────────────────────────┘
                       │ HTTP/REST API
┌──────────────────────▼──────────────────────────────────────┐
│                  LARAVEL BACKEND                           │
│  ┌─────────────┐  ┌──────────────┐  ┌───────────────────┐  │
│  │   Sanctum   │  │  Controllers │  │      Models       │  │
│  │    Auth     │  │  (MVC Pattern│  │  Users/Projects/  │  │
│  └─────────────┘  └──────────────┘  │  Files/Analysis   │  │
│  ┌─────────────────────────────────┐ └───────────────────┘  │
│  │      Laravel Queue System       │                        │
│  │   (Async Code Analysis Jobs)    │                        │
│  └─────────────────────────────────┘                        │
└──────────────────────┬──────────────────────────────────────┘
                       │ Internal API Call
┌──────────────────────▼──────────────────────────────────────┐
│                  AI OPTIMIZATION ENGINE                      │
│              FastAPI + Python ML Models                     │
│         (Code Analysis · Optimization · Scoring)            │
└──────────────────────┬──────────────────────────────────────┘
                       │
┌──────────────────────▼──────────────────────────────────────┐
│                    MySQL DATABASE                            │
│     Users · Projects · Files · Submissions · Analysis       │
│              Conversations · Messages                        │
└─────────────────────────────────────────────────────────────┘

```

--- 

## 🗄️ Database Schema

```

users                    projects                 code\_submissions
─────────────────        ─────────────────        ─────────────────────
id                       id                       id
name                     user\_id ──────────────►  file\_id
email                    name                     user\_id
password                 description              project\_id
avatar                   status                   code\_content
provider                 created\_at               language
provider\_id              updated\_at               status (pending/done)
                                                  created\_at

files                    analysis\_results         conversations
─────────────────        ─────────────────        ─────────────────
id                       id                       id
project\_id               submission\_id            user\_id
user\_id                  issues\_found (JSON)      title
name                     suggestions (JSON)       created\_at
path                     efficiency\_score
mime\_type                optimized\_code           messages
size                     raw\_output               ─────────────────
                                                  id
                                                  conversation\_id
                                                  role (user/ai)
                                                  content

````

---

## 📡 API Endpoints

### 🔐 Authentication
| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| `POST` | `/api/register` | Create new account | ❌ |
| `POST` | `/api/login` | Login & get token | ❌ |
| `POST` | `/api/logout` | Logout & revoke token | ✅ |
| `GET` | `/api/user` | Get current user info | ✅ |
| `GET` | `/api/auth/google` | Social Login Google | ❌ |
| `GET` | `/api/auth/facebook` | Social Login Facebook | ❌ |
| `GET` | `/api/auth/apple` | Social Login Apple | ❌ |

### 📁 Projects
| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| `POST` | `/api/create-project` | Create new project | ✅ |
| `GET` | `/api/my-projects` | List all my projects | ✅ |
| `GET` | `/api/project/{id}` | Show project details | ✅ |
| `PUT` | `/api/project/{id}` | Update project | ✅ |
| `DELETE` | `/api/project/{id}` | Delete project | ✅ |

### 📂 Files
| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| `POST` | `/api/upload-file` | Upload source file | ✅ |
| `GET` | `/api/project/{id}/files` | List project files | ✅ |
| `DELETE` | `/api/file/{id}` | Delete a file | ✅ |

### 🤖 Code Analysis
| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| `POST` | `/api/submit-code` | Submit code for analysis | ✅ |
| `POST` | `/api/submission/{id}/analyze` | Trigger AI analysis | ✅ |
| `GET` | `/api/my-submissions` | List all submissions | ✅ |
| `GET` | `/api/submission/{id}` | Show submission detail | ✅ |
| `GET` | `/api/submission/{id}/result` | Get analysis result | ✅ |

### 💬 Chat System
| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| `GET` | `/api/conversations` | List all conversations | ✅ |
| `POST` | `/api/conversations` | Create conversation | ✅ |
| `GET` | `/api/conversations/{id}` | Show conversation | ✅ |
| `DELETE` | `/api/conversations/{id}` | Delete conversation | ✅ |
| `GET` | `/api/conversations/{id}/messages` | List messages | ✅ |
| `POST` | `/api/conversations/{id}/messages` | Send message | ✅ |
| `POST` | `/api/conversations/{id}/send-with-code` | Send with code/file | ✅ |

---

## 🛠️ Tech Stack

<div align="center">

| Layer | Technology | Purpose |
|-------|-----------|---------|
| 🖥️ **Backend** | Laravel 12 + PHP 8.2 | REST API, Business Logic |
| 🔐 **Auth** | Laravel Sanctum | Token-based Authentication |
| 🤖 **AI Engine** | FastAPI + Python | Code Analysis & Optimization |
| 📱 **Mobile** | Flutter | Cross-platform Mobile App |
| 🌐 **Web** | React JS | Web Application |
| 🗄️ **Database** | MySQL | Data Persistence |
| ⚡ **Queue** | Laravel Queues | Async Code Analysis Jobs |
| 🔑 **Social Auth** | Laravel Socialite | OAuth (Google/Facebook/Apple) |

</div>

<div align="center">

<img src="https://readme-typing-svg.demolab.com?font=Fira+Code&size=30&duration=3000&pause=1000&color=6366F1&center=true&vCenter=true&width=600&lines=Getting+Started+%F0%9F%9A%80;Prerequisites;Set+Up+Project" alt="Typing SVG" />

<br/>
<br/>

> *An intelligent system to optimize code efficiency across multiple languages.*

---

</div>

### 📋 Prerequisites

| Tool | Recommended Version |
| :--- | :--- |
| ![PHP](https://img.shields.io/badge/PHP-777BB4?style=flat-square&logo=php&logoColor=white) | **>= 8.2** |
| ![Composer](https://img.shields.io/badge/Composer-885630?style=flat-square&logo=composer&logoColor=white) | **Latest** |
| ![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=flat-square&logo=mysql&logoColor=white) | **>= 8.0** |
| ![FastAPI](https://img.shields.io/badge/FastAPI-009688?style=flat-square&logo=fastapi&logoColor=white) | **Latest** |

---

### ⚙️ Installation Steps

1. **Clone the repository:**
   ```bash
   git clone [https://github.com/amiramahmoud77/code-efficiency-optimization-system.git](https://github.com/amiramahmoud77/code-efficiency-optimization-system.git)
   cd code-efficiency-optimization-system
   ```

2. **Install dependencies:**
   ```bash
   composer install
   ```

3. **Configure Environment:**
   *Copy `.env.example` to `.env` and configure your database settings.*
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Run Migrations:**
   ```bash
   php artisan migrate
   ```

5. **Serve the Application:**
   ```bash
   php artisan serve
   ```




