import Button from '../../modules/atoms/button';
import { banterCards, exclusiveOffers } from '../../data/banterCardsAndOffers';
import { CardListSlot } from '../../modules/molecules/motionSlots';

export default function BanterCards() {
  return (
    <div className="bg-[#FAFAFA] px-4 sm:px-6 md:px-8 lg:px-12 py-8 sm:py-10 lg:py-16">
      <div className="grid grid-cols-12 gap-4 sm:gap-6 lg:gap-8">
        <div className="col-span-12 lg:col-span-8">
          <CardListSlot>
            <div className="grid gap-4 sm:gap-6">
              {banterCards.map(card => (
                <div key={card.id} className="bg-[#18181a] rounded-[20px] overflow-hidden">
                  <div className="flex flex-col lg:flex-row h-auto lg:h-96">
                    <div className="flex-1 bg-black rounded-[13px] overflow-hidden m-[6px]  lg:min-h-0">
                      <img
                        src={card.image}
                        className="w-full h-full object-cover"
                        alt={`${card.title} Banner`}
                      />
                    </div>

                    <div className="flex flex-col justify-between bg-transparent p-4 sm:p-6 sm:pl-5 lg:w-[330px] text-white">
                      <div className="bg-[#ad971f] text-neutral-50 text-[9px] font-semibold px-2 py-1 rounded-md w-fit mb-4">
                        {card.tag}
                      </div>

                      <div className="flex-1">
                        <h2 className="text-lg sm:text-[20px] lg:text-[22px] font-medium leading-tight sm:leading-[27px]">
                          {card.title}
                        </h2>
                        <p className="text-[#96969E] text-sm sm:text-[15px] lg:text-[16px] leading-relaxed sm:leading-[21px] mt-2">
                          {card.description}
                        </p>
                      </div>

                      <div className="flex items-center gap-3 mt-4">
                        <img
                          className="w-[30px] h-[30px] rounded-md bg-cover bg-center"
                          role="img"
                          aria-label="Author Image"
                          src={card.author.image}
                          alt={card.author.name}
                        />
                        <div>
                          <p className="text-[11px] font-semibold">{card.author.name}</p>
                          <p className="text-[#B0B0B6] text-[11px]">{card.author.role}</p>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              ))}
            </div>
          </CardListSlot>
        </div>

        <div className="col-span-12 lg:col-span-4 lg:sticky lg:top-32 lg:self-start">
          <h2 className="text-xl sm:text-2xl lg:text-3xl xl:text-4xl font-normal text-[#1c1c1c] lg:tracking-[-2.88px] leading-tight sm:leading-[43.5px]">
            Exclusive Offers
          </h2>

          <div className="mt-6 sm:mt-8 space-y-4 sm:space-y-6  ">
            {exclusiveOffers.map(offer => (
              <div
                key={offer.id}
                className="flex flex-col gap-4 sm:gap-6 rounded-[28px] border border-solid border-[#1c1c1c] p-4 sm:p-6 lg:p-8"
              >
                <div className="flex flex-col items-start gap-4 sm:gap-7">
                  <div className="font-outfit font-normal text-[#1c1c1c] text-2xl sm:text-3xl lg:text-4xl xl:text-[51px] lg:tracking-[-4.08px] leading-tight sm:leading-[61.6px]">
                    Get Early <br /> Access
                  </div>
                  <p className="font-outfit font-normal text-[#1c1c1c] text-sm sm:text-base leading-relaxed sm:leading-[19.3px]">
                    {offer.description}
                  </p>
                </div>

                <Button
                  variant="secondary"
                  size="sm"
                  className="w-full sm:w-auto sm:min-w-[180px] px-6 py-3.5 rounded-[14px] text-sm sm:text-base"
                >
                  {offer.buttonText}
                </Button>
              </div>
            ))}
          </div>
        </div>
      </div>
    </div>
  );
}
