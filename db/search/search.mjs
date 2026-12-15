import "dotenv/config";
import express from "express";
import cors from "cors";
import pg from "pg";


require("dotenv").config();
const express = require("express");
const cors = require("cors");
const { Pool } = require("pg");

const app = express();
app.use(cors());
app.use(express.json());

const pool = new Pool(); // liest PG* Variablen aus .env

// % und _ im Suchbegriff escapen, damit sie nicht als Wildcards wirken
const escapeLike = (s) => s.replace(/[\\%_]/g, "\\$&");

app.post("/api/inserate/search", async (req, res) => {
  try {
    const {
      q,            // Suchtext: Titel ODER Kategorie
      category,     // exakte Kategorie
      condition,    // z.B. "neu", "gebraucht"
      status,       // true = verfügbar, false = nicht verfügbar
      minPrice,
      maxPrice,
      limit = 20,
      offset = 0,
    } = req.body || {};

    const where = [];
    const params = [];
    const add = (value) => {
      params.push(value);
      return `$${params.length}`;
    };

    if (q && q.trim()) {
      const p = add(`%${escapeLike(q.trim())}%`);
      where.push(`(title ILIKE ${p} OR category ILIKE ${p})`);
    }
    if (category) where.push(`category = ${add(category)}`);
    if (condition) where.push(`condition = ${add(condition)}`);
    if (typeof status === "boolean") where.push(`status = ${add(status)}`);
    if (minPrice != null) where.push(`price::numeric >= ${add(Number(minPrice))}`);
    if (maxPrice != null) where.push(`price::numeric <= ${add(Number(maxPrice))}`);

    const whereSql = where.length ? `WHERE ${where.join(" AND ")}` : "";

    const lim = add(Math.min(Number(limit) || 20, 100));
    const off = add(Number(offset) || 0);

    const sql = `
      SELECT
        listingid         AS "listingId",
        sellerid          AS "sellerId",
        buyerid           AS "buyerId",
        category,
        condition,
        status,
        title,
        description,
        price::numeric    AS price,
        timecreated       AS "timeCreated",
        timeexpired       AS "timeExpired",
        timemodified      AS "timeModified"
      FROM Inserat
      ${whereSql}
      ORDER BY timecreated DESC
      LIMIT ${lim} OFFSET ${off}
    `;

    const { rows } = await pool.query(sql, params);
    res.json({ count: rows.length, results: rows });
  } catch (err) {
    console.error(err);
    res.status(500).json({ error: "Interner Serverfehler" });
  }
});

app.listen(process.env.PORT || 3000, () =>
  console.log(`API läuft auf Port ${process.env.PORT || 3000}`)
);