import { describe, expect, it } from 'vitest';

import {
  addLayer,
  applyPresetToStack,
  createEmptyStack,
  moveLayerDown,
  moveLayerUp,
  removeLayer,
  reorderLayer,
  setLayerBlendMode,
  setLayerOpacity,
  toggleLayer,
} from '../src/state/filterStack';

describe('filterStack', () => {
  it('adds layers in append order', () => {
    let stack = createEmptyStack('Untitled');
    stack = addLayer(stack, 'exposure');
    stack = addLayer(stack, 'grain');

    expect(stack.layers.map((layer) => layer.kind)).toEqual(['exposure', 'grain']);
    expect(stack.layers.every((layer) => layer.enabled)).toBe(true);
    expect(stack.layers.every((layer) => layer.opacity === 100)).toBe(true);
  });

  it('removes a layer by id without touching the rest', () => {
    let stack = createEmptyStack('Untitled');
    stack = addLayer(stack, 'exposure');
    stack = addLayer(stack, 'grain');
    const [first, second] = stack.layers;

    stack = removeLayer(stack, first!.id);

    expect(stack.layers).toHaveLength(1);
    expect(stack.layers[0]!.id).toBe(second!.id);
  });

  it('toggles enabled state for only the targeted layer', () => {
    let stack = createEmptyStack('Untitled');
    stack = addLayer(stack, 'exposure');
    stack = addLayer(stack, 'grain');
    const [first, second] = stack.layers;

    stack = toggleLayer(stack, first!.id);

    expect(stack.layers[0]!.enabled).toBe(false);
    expect(stack.layers[1]!.enabled).toBe(second!.enabled);
  });

  it('clamps opacity into the 0-100 range', () => {
    let stack = createEmptyStack('Untitled');
    stack = addLayer(stack, 'exposure');
    const layerId = stack.layers[0]!.id;

    expect(setLayerOpacity(stack, layerId, 140).layers[0]!.opacity).toBe(100);
    expect(setLayerOpacity(stack, layerId, -20).layers[0]!.opacity).toBe(0);
    expect(setLayerOpacity(stack, layerId, 57.4).layers[0]!.opacity).toBe(57);
  });

  it('updates blend mode for the targeted layer', () => {
    let stack = createEmptyStack('Untitled');
    stack = addLayer(stack, 'exposure');
    const layerId = stack.layers[0]!.id;

    stack = setLayerBlendMode(stack, layerId, 'screen');

    expect(stack.layers[0]!.blendMode).toBe('screen');
  });

  it('reorders layers by index', () => {
    let stack = createEmptyStack('Untitled');
    stack = addLayer(stack, 'exposure');
    stack = addLayer(stack, 'grain');
    stack = addLayer(stack, 'sharpen');

    stack = reorderLayer(stack, 0, 2);

    expect(stack.layers.map((layer) => layer.kind)).toEqual(['grain', 'sharpen', 'exposure']);
  });

  it('ignores out-of-range reorder requests', () => {
    let stack = createEmptyStack('Untitled');
    stack = addLayer(stack, 'exposure');

    const result = reorderLayer(stack, 0, 5);

    expect(result).toBe(stack);
  });

  it('moves a layer up and down via convenience helpers', () => {
    let stack = createEmptyStack('Untitled');
    stack = addLayer(stack, 'exposure');
    stack = addLayer(stack, 'grain');
    const grainId = stack.layers[1]!.id;

    stack = moveLayerUp(stack, grainId);
    expect(stack.layers.map((layer) => layer.kind)).toEqual(['grain', 'exposure']);

    stack = moveLayerDown(stack, grainId);
    expect(stack.layers.map((layer) => layer.kind)).toEqual(['exposure', 'grain']);
  });

  it('does not move the top layer further up or the bottom layer further down', () => {
    let stack = createEmptyStack('Untitled');
    stack = addLayer(stack, 'exposure');
    stack = addLayer(stack, 'grain');
    const [first, second] = stack.layers;

    expect(moveLayerUp(stack, first!.id)).toBe(stack);
    expect(moveLayerDown(stack, second!.id)).toBe(stack);
  });

  it('replaces the stack with a preset layer sequence', () => {
    let stack = createEmptyStack('Untitled');
    stack = addLayer(stack, 'grain');

    stack = applyPresetToStack(stack, ['exposure', 'film-emulation', 'sharpen']);

    expect(stack.layers.map((layer) => layer.kind)).toEqual(['exposure', 'film-emulation', 'sharpen']);
  });
});
