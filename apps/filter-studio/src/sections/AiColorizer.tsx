import { StubPanel } from './StubPanel';

export function AiColorizer(): JSX.Element {
  return (
    <StubPanel
      title="AI Colorizer"
      description="Automatic and manual colorization for black & white photos and video, backed by DeOldify/DDColor-class models."
      plannedCapabilities={[
        'Automatic colorization',
        'Manual color correction over the AI pass',
        'Color masks with face / clothing / sky / vegetation priority detection',
      ]}
    />
  );
}
