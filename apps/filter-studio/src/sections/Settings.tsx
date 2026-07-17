import { AI_MODELS } from '../data/aiModels';

export function Settings(): JSX.Element {
  return (
    <section className="fs-panel">
      <header className="fs-panel-header">
        <h1>Settings</h1>
        <p>Application preferences and the AI Model Manager.</p>
      </header>

      <div className="fs-glass-card">
        <h2 className="fs-card-heading">AI Model Manager</h2>
        <p>
          Install shows here as a preview of the flow; no model is downloaded or run yet because this scaffold has
          no GPU/inference backend.
        </p>
        <ul className="fs-model-list">
          {AI_MODELS.map((model) => (
            <li key={model.id} className="fs-model-row">
              <div>
                <p className="fs-model-name">{model.name}</p>
                <p className="fs-model-purpose">{model.purpose}</p>
              </div>
              <button type="button" disabled title="No inference backend wired in yet">
                {model.installState === 'not-installed' ? 'Install' : model.installState}
              </button>
            </li>
          ))}
        </ul>
      </div>
    </section>
  );
}
