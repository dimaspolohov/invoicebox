import React from "react";
import {Skeleton} from "@invoicebox/ui";

import styles from './skeleton-loader.module.css';

const SkeletonLoader = () => {
    return Array.from({length: 4}, (_, i) => (
        <div className={styles.loader}>
            <Skeleton key={i} />
        </div>
    ));
};

export default SkeletonLoader;
