import React from 'react';
import MetricCard from '../../../modules/molecules/metricCard';
import { getColSpanClass } from '../../../utils/gridUtils';

const MetricCardsGrid = ({ cards = [], onCardClick }) => {
  if (!cards.length) return null;

  return (
    <div className="grid grid-cols-12 gap-4 lg:gap-6">
      {cards.map(card => (
        <MetricCard
          key={card.id}
          {...card}
          className={`${getColSpanClass(card.colSpan)} w-full`}
          onClick={() => onCardClick?.(card.type)}
        />
      ))}
    </div>
  );
};

export default MetricCardsGrid;
