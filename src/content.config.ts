import { defineCollection } from 'astro:content';
import { glob } from 'astro/loaders';
import { z } from 'astro/zod';

// Alle pflegbaren Texte liegen als Markdown in src/content/seiten/.
// Pages CMS bearbeitet genau diese Dateien (siehe .pages.yml).
const seiten = defineCollection({
  loader: glob({ pattern: '*.md', base: './src/content/seiten' }),
  schema: z.object({
    titel: z.string(),
    beschreibung: z.string().optional(),
    stand: z.string().optional(),

    // Startseite
    eyebrow: z.string().optional(),
    name: z.string().optional(),
    rollen: z.string().optional(),
    text: z.string().optional(),
    knopf_text: z.string().optional(),
    knopf_link: z.string().optional(),

    // LifeStrings Timer
    einzeiler: z.string().optional(),
    version: z.string().optional(),
    groesse: z.string().optional(),
    macos: z.string().optional(),
    download_url: z.string().optional(),
    einleitung: z.string().optional(),
    herkunft: z.string().optional(),
    bloecke: z
      .array(z.object({ medien: z.string(), titel: z.string(), text: z.string() }))
      .optional(),
    nicht_titel: z.string().optional(),
    nicht_text: z.string().optional(),
    download_titel: z.string().optional(),
    download_text: z.string().optional(),
    update_text: z.string().optional(),
    kleingedruckt: z.string().optional(),
    installation: z.string().optional(),
    autor_titel: z.string().optional(),
    autor_text: z.string().optional(),
    marke: z.string().optional(),
  }),
});

export const collections = { seiten };
