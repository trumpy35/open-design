import { StubPanel } from './StubPanel';

export function Dashboard(): JSX.Element {
  return (
    <StubPanel
      title="Dashboard"
      description="Project overview: recent photos/videos, active filter stacks, and render queue status."
      plannedCapabilities={[
        'Recent projects and media grid',
        'Active AI model download/render queue status',
        'Quick actions: new photo project, new video project, new filter',
      ]}
    />
  );
}
