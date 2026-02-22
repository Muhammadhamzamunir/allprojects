import React from 'react';
import { motion } from 'framer-motion';
import { useLocation } from 'react-router-dom';
import { headingVariants, cardsVariants, splitText } from './motionAnimations';

const isTextTag = type =>
  typeof type === 'string' && (type === 'h1' || type === 'h2' || type === 'p');

// Render children with split text animation (word-by-word)
const renderAnimatedTextChildren = (children, locationKey = '') => {
  return React.Children.map(children, (child, idx) => {
    if (child == null || typeof child === 'boolean') return child;
    if (typeof child === 'string') {
      return <React.Fragment key={`t-${locationKey}-${idx}`}>{splitText(child)}</React.Fragment>;
    }
    if (React.isValidElement(child)) {
      // preserve <br /> tags position
      if (typeof child.type === 'string' && child.type.toLowerCase() === 'br') {
        return <br key={`br-${locationKey}-${idx}`} />;
      }
      if (child.props && child.props.children) {
        return React.cloneElement(child, {
          key: child.key || `el-${locationKey}-${idx}`,
          children: renderAnimatedTextChildren(child.props.children, locationKey),
        });
      }
      return child;
    }
    return child;
  });
};

// Render children without splitting (full text animation)
const renderFullTextChildren = (children, locationKey = '') => {
  return React.Children.map(children, (child, idx) => {
    if (child == null || typeof child === 'boolean') return child;
    if (React.isValidElement(child)) {
      if (child.props && child.props.children) {
        return React.cloneElement(child, {
          key: child.key || `el-${locationKey}-${idx}`,
          children: renderFullTextChildren(child.props.children, locationKey),
        });
      }
      return child;
    }
    return child;
  });
};

const wrapTextNode = (
  node,
  variant,
  useSplitAnimation = false,
  locationKey = '',
  nodeIndex = 0
) => {
  const variants = variant || headingVariants;
  const Tag = node.type;
  const props = node.props || {};
  const className = props.className || '';

  // Create a simple key from children text for identification
  const childrenText =
    typeof props.children === 'string' ? props.children.slice(0, 50) : `${Tag}-${nodeIndex}`;

  const MotionTag = motion[Tag] || motion.p;
  return (
    <MotionTag
      key={props.key || `${locationKey}-${Tag}-${nodeIndex}-${childrenText}`}
      className={className}
      variants={variants}
      initial="hidden"
      whileInView="visible"
      viewport={{ once: true, amount: 0.3 }}
    >
      {useSplitAnimation
        ? renderAnimatedTextChildren(props.children, locationKey)
        : renderFullTextChildren(props.children, locationKey)}
    </MotionTag>
  );
};

const mapChildrenWithTextAnimation = (
  children,
  variant,
  useSplitAnimation = false,
  locationKey = '',
  parentIndex = 0
) => {
  return React.Children.map(children, (child, idx) => {
    if (!child || typeof child === 'boolean') return child;
    const nodeIndex = `${parentIndex}-${idx}`;
    if (typeof child === 'string')
      return wrapTextNode(<p>{child}</p>, variant, useSplitAnimation, locationKey, nodeIndex);

    if (isTextTag(child.type)) {
      return wrapTextNode(child, variant, useSplitAnimation, locationKey, nodeIndex);
    }

    if (React.isValidElement(child) && child.props && child.props.children) {
      return React.cloneElement(child, {
        children: mapChildrenWithTextAnimation(
          child.props.children,
          variant,
          useSplitAnimation,
          locationKey,
          nodeIndex
        ),
      });
    }
    return child;
  });
};

// TextSlot: Animates full text without splitting (for longer paragraphs)
export const TextSlot = ({ children, variant }) => {
  const location = useLocation();
  const locationKey = location.pathname.replace(/\//g, '-') || 'root';
  const [isReady, setIsReady] = React.useState(false);

  React.useEffect(() => {
    // Small delay to ensure scroll position is set before checking viewport
    const timer = setTimeout(() => {
      setIsReady(true);
    }, 50);
    return () => clearTimeout(timer);
  }, [location.pathname]);

  if (!isReady) {
    return <>{children}</>;
  }

  return <>{mapChildrenWithTextAnimation(children, variant, false, locationKey)}</>;
};

// TextSplitAnimationSlot: Animates text word-by-word using splitText (for short paragraphs)
export const TextSplitAnimationSlot = ({ children, variant }) => {
  const location = useLocation();
  const locationKey = location.pathname.replace(/\//g, '-') || 'root';
  const [isReady, setIsReady] = React.useState(false);

  React.useEffect(() => {
    // Small delay to ensure scroll position is set before checking viewport
    const timer = setTimeout(() => {
      setIsReady(true);
    }, 50);
    return () => clearTimeout(timer);
  }, [location.pathname]);

  if (!isReady) {
    return <>{children}</>;
  }

  return <>{mapChildrenWithTextAnimation(children, variant, true, locationKey)}</>;
};

export const BlockSlot = ({ children, className = '', variant }) => {
  const location = useLocation();
  const locationKey = location.pathname.replace(/\//g, '-') || 'root';
  const variants = variant || cardsVariants;
  const [isReady, setIsReady] = React.useState(false);

  React.useEffect(() => {
    // Small delay to ensure scroll position is set before checking viewport
    const timer = setTimeout(() => {
      setIsReady(true);
    }, 50);
    return () => clearTimeout(timer);
  }, [location.pathname]);

  if (!isReady) {
    return <div className={className}>{children}</div>;
  }

  return (
    <motion.div
      key={`block-${locationKey}-${className}`}
      className={className}
      variants={variants}
      initial="hidden"
      whileInView="visible"
      viewport={{ once: true, amount: 0.2 }}
    >
      {children}
    </motion.div>
  );
};

export const CardListSlot = ({ children, className = '', variant }) => {
  const location = useLocation();
  const locationKey = location.pathname.replace(/\//g, '-') || 'root';
  const [isReady, setIsReady] = React.useState(false);

  React.useEffect(() => {
    // Small delay to ensure scroll position is set before checking viewport
    const timer = setTimeout(() => {
      setIsReady(true);
    }, 50);
    return () => clearTimeout(timer);
  }, [location.pathname]);

  // Base child animation derived from provided or default card variants
  const base = variant || cardsVariants;
  const baseVisible = (base && base.visible) || {};
  const baseHidden = (base && base.hidden) || {};
  const baseTransition = (baseVisible && baseVisible.transition) || {};
  const { duration = 0.8, ease = 'easeOut' } = baseTransition;
  const stagger = 0.15;

  const childArray = React.Children.toArray(children);
  const validElements = childArray.filter(ch => React.isValidElement(ch));

  if (!isReady) {
    return <div className={className}>{children}</div>;
  }

  if (validElements.length === 1) {
    const containerEl = validElements[0];
    const containerChildren = React.Children.toArray(containerEl.props?.children);

    return (
      <div className={className}>
        {React.cloneElement(containerEl, {
          children: containerChildren.map((gc, idx) =>
            React.isValidElement(gc) ? (
              <motion.div
                key={(gc && gc.key) || `card-${locationKey}-${idx}`}
                initial={baseHidden}
                whileInView={{
                  ...(typeof baseVisible === 'object'
                    ? Object.fromEntries(
                        Object.entries(baseVisible).filter(([k]) => k !== 'transition')
                      )
                    : {}),
                  transition: { duration, ease, delay: idx * stagger },
                }}
                viewport={{ once: true, amount: 0.2, margin: '-50px' }}
              >
                {gc}
              </motion.div>
            ) : (
              gc
            )
          ),
        })}
      </div>
    );
  }

  return (
    <div className={className}>
      {childArray.map((child, idx) => {
        if (React.isValidElement(child)) {
          return (
            <motion.div
              key={(child && child.key) || `card-${locationKey}-${idx}`}
              initial={baseHidden}
              whileInView={{
                ...(typeof baseVisible === 'object'
                  ? Object.fromEntries(
                      Object.entries(baseVisible).filter(([k]) => k !== 'transition')
                    )
                  : {}),
                transition: { duration, ease, delay: idx * stagger },
              }}
              viewport={{ once: true, amount: 0.2, margin: '-50px' }}
            >
              {child}
            </motion.div>
          );
        }
        return child;
      })}
    </div>
  );
};
