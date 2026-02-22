import ejs from 'ejs';
import path from 'path';
import fs from 'fs';

/**
 * Compiles an EJS template from the templates folder into HTML
 * @param templateName - The file name inside /templates or /templates/emails (without .ejs)
 * @param data - Dynamic data to pass into the template
 */
export async function renderTemplate<T extends object>(
  templateName: string,
  data: T
): Promise<string> {
  const templatesDir = path.join(__dirname, '..', 'templates');
  const primaryPath = path.join(templatesDir, 'emails', `${templateName}.ejs`);
  const fallbackPath = path.join(templatesDir, `${templateName}.ejs`);

  const templatePath = fs.existsSync(primaryPath)
    ? primaryPath
    : fs.existsSync(fallbackPath)
    ? fallbackPath
    : null;

  try {
    if (!templatePath) {
      console.error(
        `❌ Failed to locate template: ${templateName}. Tried:`,
        `\n- ${primaryPath}`,
        `\n- ${fallbackPath}`
      );
      throw new Error('Template file not found');
    }

    const html = await ejs.renderFile(templatePath, data, { async: true });
    return html;
  } catch (error) {
    console.error(`❌ Failed to render template: ${templateName}`, error);
    throw new Error('Template rendering failed');
  }
}
