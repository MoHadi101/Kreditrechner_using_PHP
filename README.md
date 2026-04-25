# 💰 Kreditrechner (HTML, CSS, PHP)

## 📌 Beschreibung

Dieser Kreditrechner ermöglicht es, einfach Zinsen und den Gesamtbetrag eines Kredits zu berechnen.
Die Berechnung basiert auf **einfacher Verzinsung (ohne Zinseszins)**.

---

## ⚙️ Funktionen

* Eingabe eines Kreditbetrags
* Auswahl des Zinssatzes über Radio-Buttons
* Auswahl der Laufzeit über einen Slider
* Dynamische Anzeige der Laufzeit
* Berechnung von:

  * Zinsen
  * Gesamtbetrag

---

## 🧮 Berechnungsformel

Die Zinsen werden mit folgender Formel berechnet:

```
Zinsen = Kreditbetrag * Zinssatz * Laufzeit / 100
```

Gesamtbetrag:

```
Gesamtbetrag = Kreditbetrag + Zinsen
```

---

## 🖥️ Eingaben

| Feld         | Typ          | Beispiel |
| ------------ | ------------ | -------- |
| Kreditbetrag | Zahl (Input) | 5.000 €  |
| Zinssatz     | Radio Button | 4 %      |
| Laufzeit     | Slider       | 5 Jahre  |

---

## 📊 Ausgabe

Nach dem Absenden des Formulars werden folgende Werte angezeigt:

* **Zinsen** (z. B. 1.000 €)
* **Gesamtbetrag** (z. B. 6.000 €)

---

## 🧰 Technologien

* HTML (Struktur)
* CSS (Layout & Styling)
* PHP (Berechnung & Logik)

---

## 🚀 Verwendung

1. Datei auf einem Server mit PHP-Unterstützung speichern (z. B. XAMPP, MAMP)
2. Im Browser öffnen (z. B. `http://localhost/index.php`)
3. Werte eingeben
4. Auf **„Berechnen“** klicken

---

## ⚠️ Hinweis

* Die Berechnung nutzt **keinen Zinseszins**, daher ist sie eine vereinfachte Darstellung.
* Für reale Finanzberechnungen sollte Zinseszins berücksichtigt werden.

---

## ✨ Erweiterungsmöglichkeiten

* Zinseszins einbauen
* Live-Berechnung ohne „Submit“
* Diagramm zur Visualisierung
* Validierung der Eingaben verbessern

---

## 👨‍💻 Autor

Projekt im Rahmen einer Übung zum Thema Webentwicklung (HTML, CSS, PHP).
