await Bun.build({
  entrypoints: [
    "./resources/blocks/blocks.ts",
    "./resources/admin/admin.ts",
    "./resources/front/front.ts",
  ],
  outdir: "./dist",
  plugins: [],
});
