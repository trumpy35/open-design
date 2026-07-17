import { StubPanel } from './StubPanel';

export function ExportCenter(): JSX.Element {
  return (
    <StubPanel
      title="Export Center"
      description="Export finished photos and video to production-ready formats."
      plannedCapabilities={[
        'Photo export: PNG, JPG, TIFF, WebP',
        'Video export: H.264, H.265, ProRes, DNxHR, AV1',
        'Metadata preservation on export',
      ]}
    />
  );
}
