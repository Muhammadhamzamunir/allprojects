import Arrow from '../../components/svgIcons/arrow';
export default function SettingCard({ title, description, icon, onClick }) {
  const IconComponent = icon?.Component || icon;
  return (
    <button
      onClick={onClick}
      className="w-full  p-6 h-64  relative bg-[#E6EDED] rounded-3xl overflow-hidden cursor-pointer flex items-center justify-between flex-col"
    >
      <div className="flex w-full items-center justify-between">
        <div>
          {IconComponent && (
            <IconComponent className="w-[43px] h-[43px] text-[#AD971F]! fill-[#AD971F]" />
          )}
        </div>
        <div
          className={`w-[50px] h-[50px] rounded-[14px] flex items-center justify-center bg-[#004D4D] text-white`}
        >
          <Arrow className="w-5 h-5 mb-1 mr-1" />
        </div>
      </div>
      <div className="w-full h-full relative overflow-hidden  ">
        <div className="flex flex-col h-full justify-end items-start">
          <h1 className="font-medium text-left text-[22px] mb-2">{title}</h1>
          <p className="text-[#6E6E6E] text-left text-base font-normal max-w-sm">{description}</p>
        </div>
      </div>
    </button>
  );
}
