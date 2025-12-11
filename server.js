import express from "express";
import OpenAI from "openai";
import dotenv from "dotenv";

dotenv.config(); // aktifkan .env

const app = express();
app.use(express.json());

// buat client openai
const openai = new OpenAI({
  apiKey: process.env.OPENAI_API_KEY
});

// endpoint chat
app.post("/chat", async (req, res) => {
  const userMessage = req.body.message;

  const reply = await openai.chat.completions.create({
    model: "gpt-4o-mini",
    messages: [
      { role: "user", content: userMessage }
    ]
  });

  res.json({
    reply: reply.choices[0].message.content
  });
});

// jalankan server
app.listen(5000, () => console.log("Server jalan di port 5000"));
