import React from 'react';
// eslint-disable-next-line no-unused-vars
import { motion } from 'framer-motion';

// Animation variants for word-by-word heading
export const headingVariants = {
  hidden: { opacity: 0, filter: 'blur(100px)' },
  visible: {
    opacity: 1,
    filter: 'blur(0px)',
    transition: {
      duration: 0.8,
      ease: 'easeOut',
    },
  },
};

// Animation variants for cards container
export const cardsVariants = {
  hidden: { opacity: 0, y: 50 },
  visible: {
    opacity: 1,
    y: 0,
    transition: {
      duration: 0.8,
      ease: 'easeOut',
      delay: 0.6,
    },
  },
};

// Split text into words for word-by-word animation
export const splitText = text => {
  return text.split(' ').map((word, index) => (
    <React.Fragment key={index}>
      <motion.span
        initial={{ opacity: 0, filter: 'blur(100px)' }}
        whileInView={{
          opacity: 1,
          filter: 'blur(0px)',
          transition: {
            duration: 0.6,
            delay: index * 0.1,
            ease: 'easeOut',
          },
        }}
        viewport={{ once: true, amount: 0.3 }}
        className="inline-block"
      >
        {word}
      </motion.span>
      {index < text.split(' ').length - 1 && ' '}
    </React.Fragment>
  ));
};

// Custom splitText function that works with animate
export const splitTextAnimate = (text, delay = 0) => {
  return text.split(' ').map((word, index) => (
    <React.Fragment key={index}>
      <motion.span
        initial={{ opacity: 0, filter: 'blur(100px)' }}
        animate={{
          opacity: 1,
          filter: 'blur(0px)',
          transition: {
            duration: 0.6,
            delay: delay + index * 0.1,
            ease: 'easeOut',
          },
        }}
        className="inline-block"
      >
        {word}
      </motion.span>
      {index < text.split(' ').length - 1 && ' '}
    </React.Fragment>
  ));
};
