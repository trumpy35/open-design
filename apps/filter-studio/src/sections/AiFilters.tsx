import { useState } from 'react';

import { FILTER_OPERATIONS } from '../data/operations';
import { FILTER_PRESETS } from '../data/presets';
import {
  addLayer,
  applyPresetToStack,
  createEmptyStack,
  moveLayerDown,
  moveLayerUp,
  removeLayer,
  setLayerBlendMode,
  setLayerOpacity,
  toggleLayer,
} from '../state/filterStack';
import { BLEND_MODES, type BlendMode, type FilterOperationKind, type FilterStack } from '../types';

export function AiFilters(): JSX.Element {
  const [stack, setStack] = useState<FilterStack>(() => createEmptyStack('Untitled Filter'));
  const [selectedOperation, setSelectedOperation] = useState<FilterOperationKind>(FILTER_OPERATIONS[0]!.kind);

  return (
    <section className="fs-panel">
      <header className="fs-panel-header">
        <h1>AI Filters</h1>
        <p>Build a filter from a stack of layers. Each layer has opacity, blend mode, and can be reordered.</p>
      </header>

      <div className="fs-filters-layout">
        <div className="fs-glass-card fs-filters-toolbar">
          <label className="fs-field">
            <span>Filter name</span>
            <input
              type="text"
              value={stack.name}
              onChange={(event) => setStack({ ...stack, name: event.target.value })}
            />
          </label>

          <label className="fs-field">
            <span>Add layer</span>
            <div className="fs-add-layer-row">
              <select
                value={selectedOperation}
                onChange={(event) => setSelectedOperation(event.target.value as FilterOperationKind)}
              >
                {FILTER_OPERATIONS.map((operation) => (
                  <option key={operation.kind} value={operation.kind}>
                    {operation.label}
                    {operation.isAiOperation ? ' (AI)' : ''}
                  </option>
                ))}
              </select>
              <button type="button" onClick={() => setStack(addLayer(stack, selectedOperation))}>
                Add
              </button>
            </div>
          </label>

          <label className="fs-field">
            <span>Start from preset</span>
            <select
              value=""
              onChange={(event) => {
                const preset = FILTER_PRESETS.find((candidate) => candidate.id === event.target.value);
                if (preset) setStack(applyPresetToStack(stack, preset.layerKinds));
              }}
            >
              <option value="" disabled>
                Choose a preset…
              </option>
              {FILTER_PRESETS.map((preset) => (
                <option key={preset.id} value={preset.id}>
                  {preset.name}
                </option>
              ))}
            </select>
          </label>
        </div>

        <ol className="fs-layer-stack" aria-label="Filter layer stack">
          {stack.layers.length === 0 && (
            <li className="fs-glass-card fs-empty-stack">No layers yet. Add one or start from a preset.</li>
          )}
          {stack.layers.map((layer, index) => (
            <li key={layer.id} className="fs-glass-card fs-layer-row">
              <div className="fs-layer-row-top">
                <label className="fs-layer-enable">
                  <input
                    type="checkbox"
                    checked={layer.enabled}
                    onChange={() => setStack(toggleLayer(stack, layer.id))}
                  />
                  <span>{layer.label}</span>
                </label>
                <div className="fs-layer-order-buttons">
                  <button
                    type="button"
                    aria-label={`Move ${layer.label} up`}
                    disabled={index === 0}
                    onClick={() => setStack(moveLayerUp(stack, layer.id))}
                  >
                    ↑
                  </button>
                  <button
                    type="button"
                    aria-label={`Move ${layer.label} down`}
                    disabled={index === stack.layers.length - 1}
                    onClick={() => setStack(moveLayerDown(stack, layer.id))}
                  >
                    ↓
                  </button>
                  <button type="button" aria-label={`Remove ${layer.label}`} onClick={() => setStack(removeLayer(stack, layer.id))}>
                    ✕
                  </button>
                </div>
              </div>

              <div className="fs-layer-row-controls">
                <label className="fs-field fs-field-inline">
                  <span>Opacity</span>
                  <input
                    type="range"
                    min={0}
                    max={100}
                    value={layer.opacity}
                    onChange={(event) => setStack(setLayerOpacity(stack, layer.id, Number(event.target.value)))}
                  />
                  <span>{layer.opacity}%</span>
                </label>

                <label className="fs-field fs-field-inline">
                  <span>Blend</span>
                  <select
                    value={layer.blendMode}
                    onChange={(event) =>
                      setStack(setLayerBlendMode(stack, layer.id, event.target.value as BlendMode))
                    }
                  >
                    {BLEND_MODES.map((mode) => (
                      <option key={mode} value={mode}>
                        {mode}
                      </option>
                    ))}
                  </select>
                </label>
              </div>
            </li>
          ))}
        </ol>
      </div>
    </section>
  );
}
