import Trust from '../svgIcons/trust';
import Quality from '../svgIcons/quality';
import Growth from '../svgIcons/growth';
import { CardListSlot } from '../../modules/molecules/motionSlots';
export default function ExpertiseCardSection() {
  const expertiseCards = [
    {
      id: 1,
      Icon: Trust,
      title: 'Trust & Professionalism',
      description:
        'We verify every professional through KYC and identity checks to ensure peace of mind for our clients.',
      iconClasses: 'absolute w-[58.33%] h-[83.34%] top-[8.32%] left-[20.84%]',
      additionalIcon: {
        Component: Trust,
        classes: 'absolute w-[25.00%] h-[25.00%] top-[25.00%] left-[37.50%]',
      },
    },
    {
      id: 2,
      Icon: Quality,
      title: 'Quality & Convenience',
      description:
        'Our seamless booking process makes it easy to discover, book, and enjoy top services with just a few clicks.',
      iconClasses: 'absolute w-[92.69%] h-[91.25%] top-[4.38%] left-[3.66%]',
    },
    {
      id: 3,
      Icon: Growth,
      title: 'Growth & Progress',
      description:
        'We support beauty and wellness professionals in building their digital presence, reaching new clients.',
      iconClasses: 'absolute w-[91.88%] h-[91.39%] top-[4.31%] left-[4.06%] -rotate-180',
      containerClasses: 'rotate-180',
    },
  ];

  return (
    <div className="bg-[#FAFAFA] px-4 sm:px-6 md:px-8 lg:px-12 py-8 sm:py-10 lg:py-16">
      <CardListSlot>
        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8  mx-auto">
          {expertiseCards.map(card => {
            const IconComponent = card.Icon;
            const AdditionalIcon = card.additionalIcon?.Component;
            return (
              <div
                key={card.id}
                className="flex flex-col items-start gap-6 px-6 sm:px-8 py-8 sm:py-10 bg-[#1c1c1c] rounded-[28px] overflow-hidden "
              >
                <div
                  className={`relative w-[68px] h-[68px] aspect-[1] ${card.containerClasses || ''}`}
                >
                  <IconComponent className={card.iconClasses} />
                  {card.additionalIcon && AdditionalIcon && (
                    <AdditionalIcon className={card.additionalIcon.classes} />
                  )}
                </div>

                <div className="flex flex-col items-start gap-10 flex-1 xl:mt-44 lg:mt-32 mt-0 ">
                  <h3 className="font-outfit font-normal text-[#fafafa] text-2xl sm:text-3xl lg:text-4xl tracking-[-2.88px] leading-[1.2]">
                    {card.title}
                  </h3>

                  <p className="font-outfit font-light text-[#fafafa] text-[20px]  tracking-[0] leading-[1.5]">
                    {card.description}
                  </p>
                </div>
              </div>
            );
          })}
        </div>
      </CardListSlot>
    </div>
  );
}
