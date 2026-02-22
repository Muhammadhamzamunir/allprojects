import React from 'react';
import {
  DndContext,
  closestCenter,
  KeyboardSensor,
  PointerSensor,
  useSensor,
  useSensors,
} from '@dnd-kit/core';
import {
  arrayMove,
  SortableContext,
  sortableKeyboardCoordinates,
  useSortable,
  verticalListSortingStrategy,
} from '@dnd-kit/sortable';
import { CSS } from '@dnd-kit/utilities';
import { Drag } from '../../svgIcons/drag';
import { ActionMenu } from '../../../modules/molecules/tableCells';
import { formatPrice } from '../../../utils/currencyUtils';

function SortableSubService({ id, info, onRemove, onEdit, isReadOnly }) {
  const { attributes, listeners, setNodeRef, transform, transition } = useSortable({ id });

  const style = {
    transform: CSS.Transform.toString(transform),
    transition,
  };

  return (
    <div
      ref={setNodeRef}
      style={style}
      className="flex items-center justify-between font-outfit bg-white rounded-full px-4 py-3 shadow-sm"
    >
      <div className="flex items-end gap-2">
        {!isReadOnly && (
          <button
            type="button"
            {...attributes}
            {...listeners}
            className="cursor-grab active:cursor-grabbing"
            aria-label="Drag subservice"
          >
            <Drag className="w-6 h-6" />
          </button>
        )}
        <span className="text-base font-medium text-[#4A4A4A]">{info.label}</span>
        <span className="text-normal text-[14px] text-[#808080]">({info.duration} minutes)</span>
      </div>
      <div className="flex items-center gap-2">
        <span className="font-semibold text-base text-[#004D4D]">
          {formatPrice(info.price, info.currency)}
        </span>
        {!isReadOnly && (
          <ActionMenu
            actions={[
              {
                id: 'edit',
                label: 'Edit',
                tone: 'primary',
                onClick: () => onEdit?.(id),
              },
              {
                id: 'remove',
                label: 'Remove',
                tone: 'danger',
                onClick: () => onRemove(id),
              },
            ]}
          />
        )}
      </div>
    </div>
  );
}

export default function DraggableSubservices({
  isReadOnly,
  selectedSubservices,
  options,
  onChange,
  onEdit,
}) {
  const sensors = useSensors(
    useSensor(PointerSensor),
    useSensor(KeyboardSensor, {
      coordinateGetter: sortableKeyboardCoordinates,
    })
  );

  const handleDragEnd = e => {
    const { active, over } = e;
    if (!over) return;

    if (active.id !== over.id) {
      const oldIndex = selectedSubservices.indexOf(active.id);
      const newIndex = selectedSubservices.indexOf(over.id);

      const reordered = arrayMove(selectedSubservices, oldIndex, newIndex);
      onChange(reordered);
    }
  };

  const handleRemove = id => {
    onChange(selectedSubservices.filter(s => s !== id));
  };

  return (
    <DndContext sensors={sensors} collisionDetection={closestCenter} onDragEnd={handleDragEnd}>
      <SortableContext
        items={selectedSubservices}
        strategy={!isReadOnly && verticalListSortingStrategy}
      >
        <div className="space-y-2">
          {selectedSubservices.map(id => {
            const info = options.find(opt => opt.value === id);
            if (!info) return null;

            return (
              <SortableSubService
                key={id}
                id={id}
                info={info}
                onRemove={handleRemove}
                onEdit={onEdit}
                isReadOnly={isReadOnly}
              />
            );
          })}
        </div>
      </SortableContext>
    </DndContext>
  );
}
