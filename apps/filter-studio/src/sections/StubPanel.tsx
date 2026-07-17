interface StubPanelProps {
  title: string;
  description: string;
  plannedCapabilities: readonly string[];
}

export function StubPanel({ title, description, plannedCapabilities }: StubPanelProps): JSX.Element {
  return (
    <section className="fs-panel">
      <header className="fs-panel-header">
        <h1>{title}</h1>
        <p>{description}</p>
      </header>
      <div className="fs-glass-card fs-stub-card">
        <p className="fs-stub-badge">Not yet implemented</p>
        <p>
          This section is scaffolded but has no processing backend wired in. Planned capabilities for this panel:
        </p>
        <ul>
          {plannedCapabilities.map((capability) => (
            <li key={capability}>{capability}</li>
          ))}
        </ul>
      </div>
    </section>
  );
}
