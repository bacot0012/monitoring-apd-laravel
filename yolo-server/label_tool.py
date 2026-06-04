import cv2
import numpy as np
import os
from pathlib import Path

class LabelTool:
    def __init__(self, images_dir, labels_dir):
        self.images_dir = Path(images_dir)
        self.labels_dir = Path(labels_dir)
        self.labels_dir.mkdir(exist_ok=True)
    
    def label_image(self, image_path):
        image = cv2.imread(str(image_path))
        # Simple labeling UI would go here
        # For now, placeholder
        print(f"Labeling {image_path}")
        # Save empty label
        label_path = self.labels_dir / image_path.with_suffix('.txt').name
        with open(label_path, 'w') as f:
            f.write('')
        cv2.imshow('Label Tool', image)
        cv2.waitKey(0)
        cv2.destroyAllWindows()

if __name__ == '__main__':
    tool = LabelTool('dataset/images/train', 'dataset/labels/train')
    # Example usage
    print('Label tool ready. Extend for full UI.')
