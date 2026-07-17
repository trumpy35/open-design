import type { BlendMode, FilterLayer, FilterOperationKind, FilterStack } from '../types';
import { FILTER_OPERATIONS } from '../data/operations';

function clampOpacity(opacity: number): number {
  if (Number.isNaN(opacity)) return 0;
  return Math.min(100, Math.max(0, Math.round(opacity)));
}

export function createEmptyStack(name: string): FilterStack {
  return { id: crypto.randomUUID(), name, layers: [] };
}

export function createLayer(kind: FilterOperationKind): FilterLayer {
  const def = FILTER_OPERATIONS.find((operation) => operation.kind === kind);
  return {
    id: crypto.randomUUID(),
    kind,
    label: def?.label ?? kind,
    enabled: true,
    opacity: 100,
    blendMode: 'normal',
  };
}

export function addLayer(stack: FilterStack, kind: FilterOperationKind): FilterStack {
  return { ...stack, layers: [...stack.layers, createLayer(kind)] };
}

export function removeLayer(stack: FilterStack, layerId: string): FilterStack {
  return { ...stack, layers: stack.layers.filter((layer) => layer.id !== layerId) };
}

export function toggleLayer(stack: FilterStack, layerId: string): FilterStack {
  return {
    ...stack,
    layers: stack.layers.map((layer) => (layer.id === layerId ? { ...layer, enabled: !layer.enabled } : layer)),
  };
}

export function setLayerOpacity(stack: FilterStack, layerId: string, opacity: number): FilterStack {
  return {
    ...stack,
    layers: stack.layers.map((layer) =>
      layer.id === layerId ? { ...layer, opacity: clampOpacity(opacity) } : layer,
    ),
  };
}

export function setLayerBlendMode(stack: FilterStack, layerId: string, blendMode: BlendMode): FilterStack {
  return {
    ...stack,
    layers: stack.layers.map((layer) => (layer.id === layerId ? { ...layer, blendMode } : layer)),
  };
}

export function reorderLayer(stack: FilterStack, fromIndex: number, toIndex: number): FilterStack {
  if (
    fromIndex === toIndex ||
    fromIndex < 0 ||
    toIndex < 0 ||
    fromIndex >= stack.layers.length ||
    toIndex >= stack.layers.length
  ) {
    return stack;
  }

  const layers = [...stack.layers];
  const [moved] = layers.splice(fromIndex, 1);
  if (moved === undefined) return stack;
  layers.splice(toIndex, 0, moved);
  return { ...stack, layers };
}

export function moveLayerUp(stack: FilterStack, layerId: string): FilterStack {
  const index = stack.layers.findIndex((layer) => layer.id === layerId);
  return index <= 0 ? stack : reorderLayer(stack, index, index - 1);
}

export function moveLayerDown(stack: FilterStack, layerId: string): FilterStack {
  const index = stack.layers.findIndex((layer) => layer.id === layerId);
  return index === -1 || index >= stack.layers.length - 1 ? stack : reorderLayer(stack, index, index + 1);
}

export function applyPresetToStack(stack: FilterStack, layerKinds: FilterOperationKind[]): FilterStack {
  return { ...stack, layers: layerKinds.map((kind) => createLayer(kind)) };
}
