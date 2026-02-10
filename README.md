# Financial Intelligence Hub (AI Microservices)

A Full-Stack AI application that analyzes financial data using a Java Microservice (Scraper/AI) and a PHP/Laravel Gateway.

## Architecture
- **Frontend/Gateway:** PHP (Laravel) - Port 8000
- **Backend/AI:** Java (Spring Boot) - Port 8080
- **Database:** SQLite (Frontend), H2 In-Memory (Backend)
- **Containerization:** Docker Compose

## How to Run (The "Magic" Command)
1. Clone the repository.
2. Create a `.env` file in the root (or set the variable in your terminal) with your OpenAI Key:
   `OPENAI_API_KEY=sk-your-key-here`
3. Run the application:
   ```bash
   docker-compose up --build

Copy .env.example to .env in the root folder and add your OpenAI API Key before running Docker