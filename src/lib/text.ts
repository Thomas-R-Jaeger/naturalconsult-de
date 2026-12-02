// Kleine Helfer für Texte aus dem CMS.

export function escapeHtml(s: string): string {
  return s
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;');
}

// Erlaubt in einzeiligen CMS-Feldern genau eine Auszeichnung: [Text](Link).
export function inlineLinks(s: string): string {
  return escapeHtml(s).replace(
    /\[([^\]]+)\]\(([^)\s]+)\)/g,
    (_m, text, href) => `<a href="${href}">${text}</a>`,
  );
}
