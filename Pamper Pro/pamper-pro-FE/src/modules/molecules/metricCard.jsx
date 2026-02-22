import Arrow from '../../components/svgIcons/arrow';
import Tooltip from '../atoms/tooltip';
import { QuestionMark as InfoIcon } from '../../components/svgIcons/questionMark';

const VARIANT_STYLES = {
  primary: {
    container: 'bg-[#004D4D] text-white min-h-[320px]',
    iconBg: 'bg-white text-[#0A2E2E]',
    title: 'text-[22px] font-medium tracking-[-0.03em]',
    value: 'text-4xl sm:text-[64px] font-semibold tracking-tight',
    subtitle: 'text-[20px]  font-light tracking-tight text-white/80',
  },
  light: {
    container: 'bg-[#E6EDED] text-[#0A2E2E] min-h-[320px]',
    iconBg: 'bg-[#004D4D] text-white',
    title: 'text-[22px] font-medium tracking-[-0.03em]',
    value: 'text-4xl sm:text-[64px] font-semibold tracking-tight',
    subtitle: 'text-[20px] font-light tracking-tight text-[#4A4A4A]',
  },
  accent: {
    container: 'bg-[#AD971F] text-white min-h-[320px]',
    iconBg: 'bg-white text-[#AD971F] hidden',
    title: 'text-[22px] font-medium tracking-[-0.03em]',
    value: 'text-4xl sm:text-[64px] font-semibold tracking-tight',
    subtitle: 'text-[20px] font-light tracking-tight text-white',
  },
};

const TOOLTIP_VARIANT_STYLES = {
  primary: {
    container:
      'bg-[#D9D9D9]/50 rounded-full flex! items-center justify-center  text-white  h-10 w-10 ',
    icon: 'w-5 h-5 ',
  },
  light: {
    container:
      'bg-[#D9D9D9]/50 rounded-full flex! items-center justify-center  text-[#004C4C]  h-10 w-10 ',
    icon: 'w-5 h-5 ',
  },
  accent: {
    container:
      'bg-[#004C4C]/20 rounded-full flex! items-center justify-center  text-white  h-10 w-10',
    icon: 'w-5 h-5',
  },
};
export default function MetricCard({
  title,
  value,
  subtitle,
  icon: IconComponent = Arrow,
  variant = 'light',
  className = '',
  iconClassName = '',
  onClick,
  isTooltip = false,
  tooltipText = '',
}) {
  const styles = VARIANT_STYLES[variant] || VARIANT_STYLES.light;

  return (
    <div
      onClick={onClick}
      className={`rounded-[28px] p-4 sm:p-6 cursor-pointer  shadow-sm flex flex-col gap-8 ${styles.container} ${className}`}
    >
      <div className="flex h-full flex-1 items-start justify-between gap-6">
        <div className="flex h-full flex-1 flex-col gap-4">
          <div className="flex items-center  justify-between gap-2">
            <p className={styles.title}>{title}</p>
            {IconComponent && (
              <div
                className={`w-[50px] h-[50px] rounded-[14px] flex items-center justify-center ${styles.iconBg} ${iconClassName}`}
              >
                <IconComponent className="w-5 h-5 mb-1 mr-1" />
              </div>
            )}
            {isTooltip && (
              <Tooltip content={tooltipText} className={TOOLTIP_VARIANT_STYLES[variant].container}>
                <InfoIcon className={TOOLTIP_VARIANT_STYLES[variant].icon} />
              </Tooltip>
            )}
          </div>
          <div className="flex flex-1 flex-col justify-end gap-2">
            <p className={styles.value}>{value}</p>
            {subtitle && <p className={styles.subtitle}>{subtitle}</p>}
          </div>
        </div>
      </div>
    </div>
  );
}
