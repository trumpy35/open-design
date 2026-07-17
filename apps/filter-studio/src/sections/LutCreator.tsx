import { StubPanel } from './StubPanel';

export function LutCreator(): JSX.Element {
  return (
    <StubPanel
      title="LUT Creator"
      description="Build, preview, import, and export 3D / .cube LUTs."
      plannedCapabilities={['3D LUT authoring', '.cube import/export', 'Live LUT preview against a reference image']}
    />
  );
}
