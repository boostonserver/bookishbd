import fs from 'node:fs/promises';
import path from 'node:path';
import { fileURLToPath, pathToFileURL } from 'node:url';

const projectRoot = path.dirname(fileURLToPath(import.meta.url));

/**
 * Collect root-relative Vite entry points exported by enabled modules.
 *
 * Every module may export a named `paths` array from Modules/<Name>/vite.config.js.
 * Invalid or missing module configs are skipped with an actionable warning.
 */
export default async function collectModuleAssetPaths(corePaths, modulesDirectory = 'Modules') {
    const inputs = new Set(corePaths);
    const modulesPath = path.resolve(projectRoot, modulesDirectory);
    const statusesPath = path.resolve(projectRoot, 'modules_statuses.json');

    let statuses;

    try {
        statuses = JSON.parse(await fs.readFile(statusesPath, 'utf8'));
    } catch (error) {
        console.warn(`[vite] Module asset discovery skipped: ${error.message}`);
        return [...inputs];
    }

    let moduleNames;

    try {
        moduleNames = await fs.readdir(modulesPath);
    } catch (error) {
        console.warn(`[vite] Cannot read ${modulesPath}: ${error.message}`);
        return [...inputs];
    }

    for (const moduleName of moduleNames.sort()) {
        if (moduleName.startsWith('.') || statuses[moduleName] !== true) {
            continue;
        }

        const configPath = path.join(modulesPath, moduleName, 'vite.config.js');

        try {
            await fs.access(configPath);
            const moduleConfig = await import(pathToFileURL(configPath).href);

            if (!Array.isArray(moduleConfig.paths)) {
                continue;
            }

            for (const asset of moduleConfig.paths) {
                if (typeof asset === 'string' && asset.trim() !== '') {
                    inputs.add(asset);
                }
            }
        } catch (error) {
            console.warn(`[vite] Unable to load assets for module ${moduleName}: ${error.message}`);
        }
    }

    return [...inputs];
}
