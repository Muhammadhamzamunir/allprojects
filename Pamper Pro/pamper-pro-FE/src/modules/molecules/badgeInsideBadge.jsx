import React, { useMemo } from 'react';
import Badge from '../atoms/badge';

const BadgeInsideBadge = ({
  outerText,
  innerText,
  outerVariant = 'secondary',
  innerVariant = 'primary',
  innerWidth,
  className = '',
  outerClassName = '',
  innerClassName = '',
  outerStyle,
  innerStyle,
  gapPx = 8,
  ...props
}) => {
  const computedOuterStyle = useMemo(() => {
    const style = { ...(outerStyle || {}) };
    if (innerWidth !== undefined && innerWidth !== null) {
      const numericWidth = typeof innerWidth === 'number' ? innerWidth : undefined;
      if (numericWidth !== undefined) {
        style.paddingRight = (style.paddingRight || 0) + numericWidth + gapPx;
      }
    }
    return style;
  }, [outerStyle, innerWidth, gapPx]);

  const computedInnerStyle = useMemo(() => {
    const style = { ...(innerStyle || {}) };
    if (innerWidth !== undefined && innerWidth !== null) {
      style.width = innerWidth;
    }
    return style;
  }, [innerStyle, innerWidth]);

  return (
    <div className={`inline-flex ${className}`} {...props}>
      <Badge variant={outerVariant} className={`relative ${outerClassName}`}>
        <span className="pl-0.5 truncate">{outerText}</span>

        <span className=" ">
          <Badge
            variant={innerVariant}
            className={`px-0! flex items-center justify-center ${innerClassName}`}
            style={computedInnerStyle}
          >
            <span className="truncate px-2 whitespace-nowrap overflow-hidden text-ellipsis">
              {innerText}
            </span>
          </Badge>
        </span>
      </Badge>
    </div>
  );
};

export default BadgeInsideBadge;
