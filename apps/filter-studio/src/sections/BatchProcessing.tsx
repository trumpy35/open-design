import { StubPanel } from './StubPanel';

export function BatchProcessing(): JSX.Element {
  return (
    <StubPanel
      title="Batch Processing"
      description="Apply a filter stack across hundreds of photos, videos, or whole folders."
      plannedCapabilities={[
        'Folder/queue ingestion',
        'Multi-GPU worker scheduling',
        'Per-job progress and failure reporting',
      ]}
    />
  );
}
