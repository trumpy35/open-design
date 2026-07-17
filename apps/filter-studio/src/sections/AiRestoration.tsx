import { StubPanel } from './StubPanel';

export function AiRestoration(): JSX.Element {
  return (
    <StubPanel
      title="AI Restoration"
      description="Repair and enhance old or damaged photos and video."
      plannedCapabilities={[
        'Scratch and dust removal',
        'Denoise and deblur',
        'Face restoration',
        'Old photo enhancement, video colorization, frame interpolation, stabilization',
      ]}
    />
  );
}
