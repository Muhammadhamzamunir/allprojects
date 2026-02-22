import React from 'react';
import IconButton from '../../modules/molecules/iconButton';
import Arrow3 from '../svgIcons/arrow3';

/**
 * IconsLongCard Component - A reusable card with icon, title, description, and action button
 * @param {ReactNode} icon - SVG icon component to display at top left
 * @param {string} title - Card title
 * @param {string} description - Card description text
 * @param {string} borderRadius - Border radius classes (e.g., "rounded-l-[28px]")
 * @param {function} onButtonClick - Click handler for the button
 */
const IconsLongCard = ({ icon, title, index, description, borderRadius = '', onButtonClick }) => {
  return (
    <div
      className={`w-full h-[282px] border border-[#1C1C1C] relative ${borderRadius} ${index === 0 ? '' : 'lg:border-l-0'} ${index === 0 ? '' : 'border-t-0 lg:border-t'} hover:shadow-lg transition-shadow duration-200`}
    >
      <div className="absolute top-[26px] left-[26px]">{icon}</div>
      <div className="absolute top-[27px] right-[27px]">
        <IconButton
          icon={<Arrow3 className="h-3 w-3" />}
          variant="gold"
          shape="none"
          className="w-[50px] h-[32px] rounded-[25px] py-3 px-[21px]"
          ariaLabel="go to"
          onClick={onButtonClick}
        />
      </div>
      <div className="absolute bottom-0 left-[26px] right-[26px] pb-[26px] flex flex-col gap-[9px]">
        <h3 className="text-[#1C1C1C] font-outfit font-normal text-[clamp(1.5rem,3vw,2rem)] leading-[1.208em] tracking-[-0.08em]">
          {title}
        </h3>
        <p className="text-[#1C1C1C] font-outfit font-normal text-sm sm:text-base leading-[1.208em]">
          {description}
        </p>
      </div>
    </div>
  );
};

export default IconsLongCard;
