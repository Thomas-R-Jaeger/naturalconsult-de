// @ts-check
import { defineConfig } from 'astro/config';

// Statischer Output: Astro erzeugt fertige HTML-Dateien in dist/,
// die per SFTP auf das IONOS-Webhosting kommen. Kein Server-Rendering.
export default defineConfig({
  site: 'https://naturalconsult.de',
  output: 'static',
  trailingSlash: 'always',
  build: { format: 'directory' },
});
