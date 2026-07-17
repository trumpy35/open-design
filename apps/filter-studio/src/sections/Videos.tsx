import { StubPanel } from './StubPanel';

export function Videos(): JSX.Element {
  return (
    <StubPanel
      title="Videos"
      description="Import, trim, and grade MP4, MOV, MKV, AVI, and ProRes footage."
      plannedCapabilities={[
        'Video import (MP4, MOV, MKV, AVI, ProRes)',
        'Timeline with real-time, GPU-accelerated playback',
        'Frame-by-frame preview',
        'Batch rendering across a project',
      ]}
    />
  );
}
