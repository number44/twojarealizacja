// rename.ts
import { readdir, rename } from "node:fs/promises";
import { join } from "node:path";

// Define the directory to process
const directoryPath = "./resources/styles/ui"; // Change this to your target directory

const targetString = "_";
const replacementString = "";

async function renameFiles(dir: string): Promise<void> {
  try {
    // 1. Read all items in the directory
    const files = await readdir(dir);

    const renamePromises = files
      // Filter only files that contain the target string
      .filter((file) => file.includes(targetString))
      .map(async (file) => {
        // Construct the new file name by replacing all occurrences
        const newFile = file.replaceAll(targetString, replacementString);

        // Get the full paths
        const oldPath = join(dir, file);
        const newPath = join(dir, newFile);

        // 2. Rename the file
        await rename(oldPath, newPath);
        console.log(`Renamed: ${file} -> ${newFile}`);
      });

    // Wait for all renaming operations to complete
    await Promise.all(renamePromises);

    console.log(
      `\n✅ Finished renaming ${renamePromises.length} files in ${dir}.`
    );
  } catch (error) {
    console.error("❌ An error occurred during file renaming:", error);
  }
}

// Run the function
renameFiles(directoryPath);
