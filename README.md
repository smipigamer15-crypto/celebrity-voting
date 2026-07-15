# 🏆 Celebrity Vote

> A real‑time voting platform where users compare celebrities and build a global ranking powered by the ELO rating system.

## 📸 Screenshots

### 🏠 Home Page – Voting Arena
![Celebrity Vote](screenshots/celebrity_vote.png)

### 🏠 Home Page – Voting Arena
![Home Page](screenshots/home.png)

### 🏆 Rating TOP‑100
![Rating Page](screenshots/rating.png)

### 👑 Admin Panel
![Admin Panel](screenshots/admin.png)

### 👤 Celebrity Profile
![Celebrity Profile](screenshots/profile.png)

## ✨ Features

### 🗳️ Voting System
- Pair voting – two random celebrities appear, user chooses the better one
- Instant pair refresh – new pair loads automatically after each vote
- ELO rating algorithm – fair ranking based on the chess rating system
- User stats – wins, streak, total votes

### 🏅 Rating & Search
- TOP‑100 global ranking – updates in real time
- Search by celebrity name – autocomplete suggestions while typing
- Celebrity profile page – detailed stats: ELO, wins, losses, win rate, position

### 👑 Admin Panel
- Add, edit, and delete celebrities
- Bulk upload celebrities
- Photo management – upload, update, delete photos with preview
- Dashboard overview of all celebrities

### 🌍 Multi‑language Support
- 🇺🇦 Ukrainian
- 🇷🇺 Russian
- 🇬🇧 English

### 🎨 Design
- Dark theme with glassmorphism effects
- Premium modern UI – unique, not a template
- Fully responsive – mobile‑first, adaptive layout
- Smooth animations – hover effects, 3D transitions, glow effects

### 🔒 Security
- IP‑based voting limit – 100 votes per day
- Anti‑spam – 5‑second cooldown between votes
- CSRF protection
- Admin authentication – login/password protected

---

## 🛠️ Tech Stack

| Category | Technologies |
|----------|--------------|
| Backend  | Laravel 12, PHP 8.2 |
| Database | PostgreSQL, Redis (caching) |
| Frontend | Blade, Tailwind CSS, Alpine.js, Font Awesome |
| Infrastructure | Docker, Nginx |
| Algorithm | ELO rating system |

---

## 🚀 Key Features Summary

- ⚡ Pair voting with instant new pair loading
- 📊 ELO‑based ranking system (chess algorithm)
- 🏆 TOP‑100 live rating
- 🔍 Autocomplete search by celebrity name
- 👤 Celebrity profile with detailed stats
- 🛡️ Admin panel with full CRUD + photo management
- 🌍 3 languages: 🇺🇦 🇷🇺 🇬🇧
- 🎨 Dark glassmorphism UI with animations
- 📱 Fully responsive design
- 🔒 IP‑based limits, anti‑spam, CSRF protection

---

## 🏃 How to Run Locally

### Prerequisites
- Docker & Docker Compose
- Git

### Installation

Clone the repository and navigate to the project folder:
```bash
git clone https://github.com/smipigamer15-crypto/celebrity-voting.git
cd celebrity-voting