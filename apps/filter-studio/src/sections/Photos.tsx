import { StubPanel } from './StubPanel';

export function Photos(): JSX.Element {
  return (
    <StubPanel
      title="Photos"
      description="Import and edit JPG, PNG, TIFF, RAW, HEIC, and WebP photos."
      plannedCapabilities={[
        'Photo import (JPG, PNG, TIFF, RAW, HEIC, WebP)',
        'Exposure, contrast, shadows/highlights, curves, HSL, white balance',
        'Skin tone, grain, texture, clarity, sharpness, noise reduction',
        'AI upscaling',
        'Before/after comparison slider',
      ]}
    />
  );
}
