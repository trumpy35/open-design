# AI Filter Studio (scaffold)

Standalone UI scaffold for a professional AI-assisted photo/video filter editor:
dark, glassmorphism shell with Dashboard / Photos / Videos / AI Filters / LUT
Creator / AI Colorizer / AI Restoration / Batch Processing / Export Center /
Settings sections.

## What's real here

- The **AI Filters** layer-stack editor: add/remove/reorder layers, per-layer
  opacity and blend mode, enable/disable, and applying a named preset
  (Kodak Vision3, Portra 400, Cinestill 800T, Netflix Style, etc.) as a
  starting layer sequence. The stack-mutation logic lives in
  `src/state/filterStack.ts` and is covered by `tests/filterStack.test.ts`.
- The Settings panel's AI Model Manager list (DDColor, DeOldify, Real-ESRGAN,
  GFPGAN, CodeFormer, RIFE, Segment Anything) — install buttons are disabled;
  there is no download/inference backend behind them yet.

## What's a stub

Every other panel (Dashboard, Photos, Videos, LUT Creator, AI Colorizer, AI
Restoration, Batch Processing, Export Center) renders a placeholder listing
its planned capabilities. None of the following exist yet:

- Photo/video decoding, GPU-accelerated playback, or a render pipeline
- Any AI model inference (colorization, upscaling, face restoration, frame
  interpolation, segmentation, etc.)
- LUT authoring/import/export
- Batch/multi-GPU job scheduling
- Export encoding

## Why this is its own app, decoupled from the rest of the repo

This is a different product from Open Design (the agentic design workspace
this monorepo otherwise builds). It does not use `packages/contracts`, does
not talk to `apps/daemon`, and is intentionally exempt from this repo's
"every capability needs an HTTP endpoint + web UI + `od` CLI subcommand"
rule (see root `AGENTS.md` § Capability exposure) — that rule governs Open
Design's own daemon-backed capabilities, not this standalone scaffold. It
lives under `apps/` only because that's where this workspace's `pnpm-workspace.yaml`
picks up installable packages.

A real build-out would need a GPU inference backend (PyTorch/CUDA/ONNX
Runtime/TensorRT), FFmpeg/OpenCV integration, and a model manager capable of
downloading and running the listed AI models — none of which belong in this
TypeScript-only workspace as-is. That's a separate, follow-up architectural
decision, not something this scaffold decides.

## Commands

```bash
pnpm --filter @open-design/filter-studio dev        # esbuild watch + static serve on :17620
pnpm --filter @open-design/filter-studio build       # bundle to dist/
pnpm --filter @open-design/filter-studio typecheck
pnpm --filter @open-design/filter-studio test
```
